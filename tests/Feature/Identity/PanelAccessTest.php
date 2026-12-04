<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Identity\Models\User;
use App\Modules\Organizations\Models\Organization;
use App\Modules\Organizations\Models\OrganizationMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(AccessSeeder::class);
});

it('blocks users without a staff role from both panels', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin')->assertForbidden();
    $this->actingAs($user)->get('/staff')->assertForbidden();
});

it('allows administrators into the admin panel only', function (): void {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($admin)->get('/staff')->assertForbidden();
});

it('allows moderators into the staff panel only', function (): void {
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    $this->actingAs($moderator)->get('/staff')->assertOk();
    $this->actingAs($moderator)->get('/admin')->assertForbidden();
});

it('denies panel access to suspended staff', function (): void {
    $moderator = User::factory()->suspended()->create();
    $moderator->assignRole('moderator');

    $this->actingAs($moderator)->get('/staff')->assertForbidden();
});

it('limits user management to the right administrative roles', function (): void {
    $reporter = User::factory()->create();
    $auditor = User::factory()->create();
    $auditor->assignRole('auditor');
    $administrator = User::factory()->create();
    $administrator->assignRole('administrator');
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');
    $target = User::factory()->create();

    expect(Gate::forUser($reporter)->allows('viewAny', User::class))->toBeFalse()
        ->and(Gate::forUser($auditor)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($auditor)->allows('create', User::class))->toBeFalse()
        ->and(Gate::forUser($auditor)->allows('update', $target))->toBeFalse()
        ->and(Gate::forUser($administrator)->allows('create', User::class))->toBeTrue()
        ->and(Gate::forUser($administrator)->allows('update', $target))->toBeTrue()
        ->and(Gate::forUser($administrator)->allows('update', $superAdmin))->toBeFalse()
        ->and(Gate::forUser($superAdmin)->allows('update', $superAdmin))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('delete', $superAdmin))->toBeFalse()
        ->and(Gate::forUser($superAdmin)->allows('delete', $target))->toBeTrue();
});

it('limits organization management by role', function (): void {
    $partnerManager = User::factory()->create();
    $partnerManager->assignRole('partner_manager');
    $auditor = User::factory()->create();
    $auditor->assignRole('auditor');
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    expect(Gate::forUser($partnerManager)->allows('viewAny', Organization::class))->toBeTrue()
        ->and(Gate::forUser($partnerManager)->allows('create', Organization::class))->toBeTrue()
        ->and(Gate::forUser($auditor)->allows('viewAny', Organization::class))->toBeTrue()
        ->and(Gate::forUser($auditor)->allows('create', Organization::class))->toBeFalse()
        ->and(Gate::forUser($moderator)->allows('viewAny', Organization::class))->toBeFalse();
});

it('creates organizations with generated identifiers and soft deletes', function (): void {
    $organization = Organization::create([
        'name' => 'Safe Payments Ltd',
        'type' => Organization::TYPE_MFS,
        'status' => Organization::STATUS_PENDING,
    ]);

    expect($organization->public_id)->not->toBeNull()
        ->and($organization->slug)->toBe('safe-payments-ltd');

    $organization->delete();

    expect(Organization::withTrashed()->findOrFail($organization->getKey())->trashed())->toBeTrue();
});

it('manages organization memberships in the admin panel', function (): void {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $organization = Organization::create([
        'name' => 'Support Network',
        'type' => Organization::TYPE_NGO,
        'status' => Organization::STATUS_VERIFIED,
    ]);

    $member = User::factory()->create();

    OrganizationMember::create([
        'organization_id' => $organization->getKey(),
        'user_id' => $member->getKey(),
        'role' => OrganizationMember::ROLE_MEMBER,
        'status' => OrganizationMember::STATUS_ACTIVE,
    ]);

    expect($organization->members()->count())->toBe(1)
        ->and($organization->members()->first()?->user?->is($member))->toBeTrue();

    $this->actingAs($admin)
        ->get(route('filament.admin.resources.organizations.edit', ['record' => $organization->getKey()]))
        ->assertOk();
});

it('allows moderators to view number intelligence', function (): void {
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    $this->actingAs($moderator)
        ->get(route('filament.staff.resources.numbers.index'))
        ->assertOk();
});

it('allows content editors to manage guides in the staff panel', function (): void {
    $editor = User::factory()->create();
    $editor->assignRole('content_editor');

    $this->actingAs($editor)
        ->get(route('filament.staff.resources.content-articles.index'))
        ->assertOk()
        ->assertSee('Articles');
});
