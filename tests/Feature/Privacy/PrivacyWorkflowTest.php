<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Exceptions\LegalHoldException;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Privacy\Services\PrivacyRequestService;
use App\Modules\Privacy\Services\UserAnonymizer;
use App\Modules\Reporting\Models\ReportMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('requires authentication for privacy data export', function (): void {
    $this->get(route('privacy.export'))
        ->assertRedirect(route('login'));
});

it('exports owned data without exposing internal report messages', function (): void {
    $user = User::factory()->create(['email' => 'export@example.test']);
    $report = makeReportRecord([
        'reporter_id' => $user->getKey(),
        'reference' => 'FSB-EXPORT-1',
    ]);

    ReportMessage::query()->create([
        'report_id' => $report->getKey(),
        'sender_type' => 'user',
        'sender_id' => $user->getKey(),
        'direction' => 'outbound',
        'visibility' => 'public',
        'body' => 'Public reporter message',
    ]);

    ReportMessage::query()->create([
        'report_id' => $report->getKey(),
        'sender_type' => 'user',
        'direction' => 'internal',
        'visibility' => 'internal',
        'body' => 'Internal investigator note',
    ]);

    $response = $this->actingAs($user)
        ->get(route('privacy.export'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json');

    $payload = $response->streamedContent();

    expect($payload)
        ->toContain('export@example.test')
        ->toContain('FSB-EXPORT-1')
        ->toContain('Public reporter message')
        ->not->toContain('Internal investigator note');

    expect(PrivacyRequest::query()->where('user_id', $user->getKey())->where('type', PrivacyRequest::TYPE_EXPORT)->count())->toBe(1);
});

it('records correction requests and shows them on the profile', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('privacy.requests.store'), [
            'type' => PrivacyRequest::TYPE_CORRECTION,
            'details' => 'My contact phone number is incorrect and should be removed.',
        ])
        ->assertRedirect()
        ->assertSessionHas('status', __('privacy.request_submitted'));

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee(__('privacy.types.correction'));

    expect(PrivacyRequest::query()->where('user_id', $user->getKey())->open()->count())->toBe(1);
});

it('records a deletion request and deactivates the account', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('long-enough-password'),
    ]);

    $this->actingAs($user)
        ->post(route('privacy.requests.store'), [
            'type' => PrivacyRequest::TYPE_DELETION,
            'details' => 'Please delete my account and remove my contact information.',
            'password' => 'long-enough-password',
        ])
        ->assertRedirect(route('home'))
        ->assertSessionHas('status', __('privacy.deletion_requested'));

    $this->assertGuest();
    expect($user->fresh()->status)->toBe(User::STATUS_DEACTIVATED)
        ->and(PrivacyRequest::query()->where('user_id', $user->getKey())->where('type', PrivacyRequest::TYPE_DELETION)->firstOrFail()->due_at)->not->toBeNull();
});

it('requires a confirmed password for deletion requests and blocks duplicates', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('long-enough-password'),
    ]);

    $this->actingAs($user)
        ->post(route('privacy.requests.store'), [
            'type' => PrivacyRequest::TYPE_DELETION,
            'details' => 'Delete all of my personal information from this service.',
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors('password');

    $this->actingAs($user)
        ->post(route('privacy.requests.store'), [
            'type' => PrivacyRequest::TYPE_DELETION,
            'details' => 'Delete all of my personal information from this service.',
            'password' => 'long-enough-password',
        ])
        ->assertRedirect(route('home'));

    $user = $user->fresh();

    expect(PrivacyRequest::query()->where('user_id', $user->getKey())->count())->toBe(1)
        ->and($user->status)->toBe(User::STATUS_DEACTIVATED);
});

it('anonymizes the account and unlinks owned records', function (): void {
    $user = User::factory()->create(['email' => 'delete@example.test']);
    $report = makeReportRecord([
        'reporter_id' => $user->getKey(),
        'contact_name' => 'Original Name',
        'contact_email' => 'owner@example.test',
        'contact_phone' => '01700000000',
    ]);

    $message = ReportMessage::query()->create([
        'report_id' => $report->getKey(),
        'sender_type' => 'user',
        'sender_id' => $user->getKey(),
        'direction' => 'outbound',
        'visibility' => 'public',
        'body' => 'Message authored by reporter',
    ]);

    $evidence = EvidenceFile::query()->create([
        'report_id' => $report->getKey(),
        'uploader_id' => $user->getKey(),
        'disk' => 'evidence',
        'path' => 'evidence/test-'.Str::uuid().'.txt',
        'original_name' => 'proof.txt',
        'mime_type' => 'text/plain',
        'size_bytes' => 12,
        'sha256' => str_repeat('a', 64),
        'scan_status' => EvidenceFile::SCAN_CLEAN,
        'status' => EvidenceFile::STATUS_ACTIVE,
    ]);

    app(UserAnonymizer::class)->anonymize($user);

    $user->refresh();
    $report->refresh();
    $evidence->refresh();

    expect($user->status)->toBe(User::STATUS_DEACTIVATED)
        ->and($user->email)->toBe('deleted+'.$user->getKey().'@anon.invalid')
        ->and($user->anonymized_at)->not->toBeNull()
        ->and($user->getAppAuthenticationSecret())->toBeNull()
        ->and($report->reporter_id)->toBeNull()
        ->and($report->contact_name)->toBeNull()
        ->and($report->contact_email)->toBeNull()
        ->and($report->contact_phone)->toBeNull()
        ->and($message->fresh()->sender_id)->toBeNull()
        ->and($evidence->uploader_id)->toBeNull();
});

it('refuses to anonymize accounts under legal hold', function (): void {
    $user = User::factory()->create([
        'email' => 'hold@example.test',
        'legal_hold' => true,
    ]);

    expect(fn () => app(UserAnonymizer::class)->anonymize($user))
        ->toThrow(LegalHoldException::class);

    expect($user->fresh()->email)->toBe('hold@example.test')
        ->and($user->fresh()->anonymized_at)->toBeNull();
});

it('completes deletion requests by anonymizing the linked account', function (): void {
    $this->seed(AccessSeeder::class);
    $user = User::factory()->create(['email' => 'request-delete@example.test']);
    $request = PrivacyRequest::query()->create([
        'user_id' => $user->getKey(),
        'email' => $user->email,
        'type' => PrivacyRequest::TYPE_DELETION,
        'status' => PrivacyRequest::STATUS_PENDING,
        'details' => 'Delete my account.',
    ]);

    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $completed = app(PrivacyRequestService::class)->complete($request, $admin, 'Account anonymized.');

    expect($completed->status)->toBe(PrivacyRequest::STATUS_COMPLETED)
        ->and($completed->handled_by)->toBe($admin->getKey())
        ->and($user->fresh()->anonymized_at)->not->toBeNull();
});

it('renders the privacy request admin resource for authorized staff', function (): void {
    $this->seed(AccessSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $auditor = User::factory()->create();
    $auditor->assignRole('auditor');

    $this->actingAs($admin)
        ->get('/admin/privacy-requests')
        ->assertOk();

    $reporter = User::factory()->create();

    $this->actingAs($reporter)
        ->get('/admin/privacy-requests')
        ->assertForbidden();
});

it('anonymizes due deactivated users and completes their deletion requests', function (): void {
    $user = User::factory()->create([
        'email' => 'due@example.test',
        'status' => User::STATUS_DEACTIVATED,
    ]);

    User::query()->whereKey($user->getKey())->update([
        'updated_at' => now()->subDays(31),
    ]);

    $request = PrivacyRequest::query()->create([
        'user_id' => $user->getKey(),
        'email' => $user->email,
        'type' => PrivacyRequest::TYPE_DELETION,
        'status' => PrivacyRequest::STATUS_PENDING,
        'details' => 'Delete my account.',
    ]);

    $held = User::factory()->create([
        'email' => 'held@example.test',
        'status' => User::STATUS_DEACTIVATED,
        'legal_hold' => true,
    ]);

    User::query()->whereKey($held->getKey())->update([
        'updated_at' => now()->subDays(31),
    ]);

    expect(Artisan::call('privacy:anonymize-due'))->toBe(0);

    expect($user->fresh()->anonymized_at)->not->toBeNull()
        ->and($request->fresh()->status)->toBe(PrivacyRequest::STATUS_COMPLETED)
        ->and($held->fresh()->anonymized_at)->toBeNull();
});
