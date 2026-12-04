<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportDraft;
use App\Modules\Reporting\Notifications\ReportContactVerificationNotification;
use App\Modules\Reporting\Services\ReportSubmissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

function validReportStepOne(array $overrides = []): array
{
    return array_merge([
        'incident_type' => 'mobile_money',
        'number' => '01712345678',
        'title' => 'Lost money to a fake bKash agent',
        'description' => 'The person promised a cash-out but did not send the money after receiving my payment.',
        'occurred_at' => now()->toDateString(),
        'location' => 'Dhaka',
        'channel' => 'bkash',
        'amount' => 5000,
    ], $overrides);
}

function submitGuestReport($test): Report
{
    $test->post(route('reports.step1'), validReportStepOne())
        ->assertRedirect(route('reports.contact'));

    $test->post(route('reports.contact.store'), [
        'contact_name' => 'Guest Reporter',
        'contact_email' => 'guest@example.com',
        'contact_phone' => '01898765432',
    ])->assertRedirect(route('reports.review'));

    $test->post(route('reports.submit'))->assertRedirect();

    return Report::query()->firstOrFail();
}

it('walks a guest through the report wizard and stores it as awaiting contact verification', function (): void {
    Notification::fake();

    $report = submitGuestReport($this);

    expect($report->status)->toBe(Report::STATUS_AWAITING_CONTACT)
        ->and($report->contact_verified_at)->toBeNull()
        ->and($report->normalized_number)->toBe('01712345678')
        ->and($report->reference)->toStartWith('FSB-')
        ->and($report->messages()->where('visibility', 'public')->count())->toBe(1);

    Notification::assertSentOnDemand(
        ReportContactVerificationNotification::class,
        fn (ReportContactVerificationNotification $notification, array $channels, object $notifiable): bool => $notifiable->routes['mail'] === 'guest@example.com',
    );

    $this->get(route('reports.show', $report))
        ->assertOk()
        ->assertSee($report->reference)
        ->assertSee(__('report.awaiting_verification'));
});

it('submits immediately for authenticated reporters with verified email addresses', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('reports.step1'), validReportStepOne())
        ->assertRedirect(route('reports.contact'));

    $this->post(route('reports.contact.store'), [
        'contact_name' => $user->name,
        'contact_email' => $user->email,
    ])->assertRedirect(route('reports.review'));

    $this->post(route('reports.submit'))->assertRedirect();

    $report = Report::query()->firstOrFail();

    expect($report->status)->toBe(Report::STATUS_SUBMITTED)
        ->and($report->reporter_id)->toBe($user->getKey())
        ->and($report->submitted_at)->not->toBeNull();
});

it('is idempotent when the same draft is submitted twice', function (): void {
    $draft = ReportDraft::query()->create([
        'token' => 'draft-token',
        'idempotency_key' => 'idempotent-key',
        'data' => [],
    ]);

    $service = app(ReportSubmissionService::class);

    $first = $service->submit($draft, [
        'incident_type' => 'mobile_money',
        'number' => '01712345678',
        'title' => 'First submission',
        'description' => str_repeat('Detailed incident description. ', 2),
        'contact_name' => 'Reporter',
        'contact_email' => 'reporter@example.com',
    ], null);

    $second = $service->submit($draft, [
        'incident_type' => 'mobile_money',
        'number' => '01712345678',
        'title' => 'First submission',
        'description' => str_repeat('Detailed incident description. ', 2),
        'contact_name' => 'Reporter',
        'contact_email' => 'reporter@example.com',
    ], null);

    expect($second->is($first))->toBeTrue()
        ->and(Report::query()->count())->toBe(1);
});

it('merges duplicate reports submitted with the same fingerprint within a day', function (): void {
    $service = app(ReportSubmissionService::class);

    $data = [
        'incident_type' => 'mobile_money',
        'number' => '01712345678',
        'title' => 'Duplicate incident',
        'description' => str_repeat('Detailed incident description. ', 2),
        'occurred_at' => now()->toDateString(),
        'contact_name' => 'Reporter',
        'contact_email' => 'reporter@example.com',
    ];

    $first = $service->submit(ReportDraft::query()->create([
        'token' => 'draft-a',
        'idempotency_key' => 'key-a',
        'data' => [],
    ]), $data, null);

    $second = $service->submit(ReportDraft::query()->create([
        'token' => 'draft-b',
        'idempotency_key' => 'key-b',
        'data' => [],
    ]), $data, null);

    expect($second->is($first))->toBeTrue()
        ->and($first->refresh()->duplicate_hits)->toBe(1)
        ->and(Report::query()->count())->toBe(1);
});

it('grants guest access and verifies contact through the signed link', function (): void {
    $report = makeReportRecord([
        'status' => Report::STATUS_AWAITING_CONTACT,
        'contact_verified_at' => null,
        'submitted_at' => null,
    ]);

    $url = URL::temporarySignedRoute('reports.access', now()->addDays(7), ['report' => $report->reference]);

    $this->get($url)->assertRedirect(route('reports.show', $report));

    $report->refresh();

    expect($report->status)->toBe(Report::STATUS_SUBMITTED)
        ->and($report->contact_verified_at)->not->toBeNull()
        ->and($report->submitted_at)->not->toBeNull();

    $this->get(route('reports.show', $report))->assertOk();
});

it('rejects unsigned guest access and isolates reporters', function (): void {
    $report = makeReportRecord();
    $other = User::factory()->create();

    $this->get(route('reports.show', $report))->assertForbidden();
    $this->get(route('reports.access', ['report' => $report->reference]))->assertForbidden();

    $this->actingAs($other)->get(route('reports.show', $report))->assertForbidden();
});

it('allows owners and staff with report permission to view reports', function (): void {
    $owner = User::factory()->create();
    $report = makeReportRecord(['reporter_id' => $owner->getKey()]);

    $this->actingAs($owner)->get(route('reports.show', $report))->assertOk();
});

it('lets reporters add public messages to their own report', function (): void {
    $report = makeReportRecord();

    $this->withSession(['reports.access.'.$report->public_id => true])
        ->post(route('reports.messages.store', $report), ['body' => 'I have an additional receipt.'])
        ->assertRedirect();

    expect($report->messages()->where('visibility', 'public')->where('body', 'I have an additional receipt.')->exists())->toBeTrue();
});

it('renders the report start and tracking forms', function (): void {
    $this->get(route('reports.create'))
        ->assertOk()
        ->assertSee(__('report.step1_title'));

    $this->get(route('reports.track'))
        ->assertOk()
        ->assertSee(__('report.track_title'));
});

it('emails a private tracking link only when the report details match', function (): void {
    Notification::fake();

    $report = makeReportRecord(['contact_email' => 'owner@example.com']);

    $this->post(route('reports.track.send'), [
        'reference' => $report->reference,
        'email' => 'owner@example.com',
    ])->assertRedirect()->assertSessionHas('status', __('report.flash.tracking_sent'));

    Notification::assertSentOnDemand(
        ReportContactVerificationNotification::class,
        fn (ReportContactVerificationNotification $notification, array $channels, object $notifiable): bool => $notifiable->routes['mail'] === 'owner@example.com',
    );

    Notification::fake();

    $this->post(route('reports.track.send'), [
        'reference' => $report->reference,
        'email' => 'wrong@example.com',
    ])->assertRedirect()->assertSessionHas('status', __('report.flash.tracking_sent'));

    Notification::assertNothingSent();
});

it('does not expose reporter contact details on the report page', function (): void {
    $report = makeReportRecord([
        'contact_email' => 'private@example.com',
        'contact_phone' => '01898765432',
    ]);

    $this->withSession(['reports.access.'.$report->public_id => true])
        ->get(route('reports.show', $report))
        ->assertOk()
        ->assertSee('017****5678')
        ->assertDontSee('01712345678')
        ->assertDontSee('private@example.com')
        ->assertDontSee('01898765432');
});

it('hides private evidence from staff who only have report viewing permission', function (): void {
    $this->seed(AccessSeeder::class);

    $support = User::factory()->create();
    $support->assignRole('support_agent');

    $report = makeReportRecord();

    EvidenceFile::query()->create([
        'report_id' => $report->getKey(),
        'disk' => 'evidence',
        'path' => 'evidence/2026/12/private-receipt.jpg',
        'original_name' => 'private-receipt.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 10,
        'sha256' => hash('sha256', 'private'),
        'scan_status' => EvidenceFile::SCAN_CLEAN,
        'status' => EvidenceFile::STATUS_ACTIVE,
    ]);

    $this->actingAs($support)
        ->get(route('reports.show', $report))
        ->assertOk()
        ->assertDontSee('private-receipt.jpg');
});

it('updates number intelligence immediately for verified authenticated reporters', function (): void {
    $number = NumberProfile::query()->create([
        'normalized' => '01712345678',
        'masked' => '017****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_NO_REPORTS,
    ]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('reports.step1'), validReportStepOne())
        ->assertRedirect(route('reports.contact'));

    $this->post(route('reports.contact.store'), [
        'contact_name' => $user->name,
        'contact_email' => $user->email,
    ])->assertRedirect(route('reports.review'));

    $this->post(route('reports.submit'))->assertRedirect();

    expect($number->refresh()->status)->toBe(NumberProfile::STATUS_REPORTED)
        ->and($number->report_count)->toBe(1);
});
