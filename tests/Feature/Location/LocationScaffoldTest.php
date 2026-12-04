<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Identity\Models\User;
use App\Modules\Location\Database\Seeders\LocationSeeder;
use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use App\Modules\Location\Models\Upazila;
use App\Modules\Location\Services\LocationAggregateService;
use App\Modules\Location\Services\LocationService;
use App\Modules\Reporting\Models\ReportDraft;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function locationReportStepOne(array $overrides = []): array
{
    return array_merge([
        'incident_type' => 'mobile_money',
        'number' => '01712345678',
        'title' => 'Lost money to a fake bKash agent',
        'description' => 'The person promised a cash-out but did not send the money after receiving my payment.',
        'occurred_at' => now()->toDateString(),
        'channel' => 'bkash',
        'amount' => 5000,
    ], $overrides);
}

/**
 * @param  array<string, mixed>  $overrides
 */
function locationReportRecord(array $overrides = []): void
{
    makeReportRecord($overrides);
}

it('seeds consistent bilingual location reference data idempotently', function (): void {
    $this->seed(LocationSeeder::class);

    $counts = [Division::query()->count(), District::query()->count(), Upazila::query()->count()];

    expect($counts[0])->toBe(8)
        ->and($counts[1])->toBe(64)
        ->and($counts[2])->toBeGreaterThanOrEqual(490);

    expect(Division::query()->where('name_bn', '')->orWhere('name_en', '')->count())->toBe(0)
        ->and(District::query()->where('name_bn', '')->orWhere('name_en', '')->count())->toBe(0)
        ->and(Upazila::query()->where('name_bn', '')->orWhere('name_en', '')->count())->toBe(0);

    foreach (District::query()->with('division')->get() as $district) {
        expect($district->division)->not->toBeNull();
    }

    foreach (Upazila::query()->with('district')->get() as $upazila) {
        expect($upazila->district)->not->toBeNull();
    }

    $this->seed(LocationSeeder::class);

    expect([Division::query()->count(), District::query()->count(), Upazila::query()->count()])->toBe($counts);
});

it('keeps location insight disabled by default', function (): void {
    config()->set('location.enabled', false);

    expect(config('location.enabled'))->toBeFalse();
    $this->get(route('locations.insights'))->assertNotFound();
});

it('coarsens a district selection to its division', function (): void {
    $this->seed(LocationSeeder::class);

    $gazipur = District::query()->where('name_en', 'Gazipur')->firstOrFail();
    $otherDivision = Division::query()->whereKeyNot($gazipur->division_id)->firstOrFail();
    $service = app(LocationService::class);

    expect($service->coarsen(null, $gazipur->id))->toBe([
        'division_id' => $gazipur->division_id,
        'district_id' => $gazipur->id,
    ])->and($service->coarsen($gazipur->division_id, $gazipur->id))->toBe([
        'division_id' => $gazipur->division_id,
        'district_id' => $gazipur->id,
    ])->and($service->coarsen($gazipur->division_id, null))->toBe([
        'division_id' => $gazipur->division_id,
        'district_id' => null,
    ])->and(fn () => $service->coarsen($otherDivision->id, $gazipur->id))
        ->toThrow(InvalidArgumentException::class);
});

it('suppresses small location aggregates and ignores free text', function (): void {
    $this->seed(LocationSeeder::class);
    config()->set('location.aggregate_minimum_group_size', 5);

    $dhaka = Division::query()->where('name_en', 'Dhaka')->firstOrFail();
    $service = app(LocationAggregateService::class);

    foreach (range(1, 4) as $index) {
        locationReportRecord([
            'reference' => 'FSB-LOC-'.$index,
            'division_id' => $dhaka->id,
            'location' => 'Gazipur, Dhaka',
        ]);
    }

    $countFor = fn (): ?int => collect($service->reportCountsByDivision())
        ->first(fn (array $group): bool => $group['division']->is($dhaka))['count'];

    expect($countFor())->toBeNull()
        ->and($service->suppress(4))->toBeNull()
        ->and($service->suppress(5))->toBe(5);

    locationReportRecord(['reference' => 'FSB-LOC-5', 'division_id' => $dhaka->id]);

    expect($countFor())->toBe(5);

    locationReportRecord(['reference' => 'FSB-LOC-6', 'location' => 'Gazipur, Dhaka']);

    expect($countFor())->toBe(5);
});

it('shows only division-level totals on the public insight page', function (): void {
    $this->seed(LocationSeeder::class);
    config()->set('location.enabled', true);
    config()->set('location.aggregate_minimum_group_size', 2);
    app()->setLocale('en');

    $dhaka = Division::query()->where('name_en', 'Dhaka')->firstOrFail();
    $gazipur = District::query()->where('name_en', 'Gazipur')->firstOrFail();
    $khulna = Division::query()->where('name_en', 'Khulna')->firstOrFail();

    foreach (range(1, 5) as $index) {
        locationReportRecord([
            'reference' => 'FSB-PUB-'.$index,
            'division_id' => $dhaka->id,
            'district_id' => $gazipur->id,
            'location' => 'Gazipur, Dhaka',
        ]);
    }

    locationReportRecord([
        'reference' => 'FSB-PUB-KHULNA',
        'division_id' => $khulna->id,
        'location' => 'Khalishpur, Khulna',
    ]);

    $this->get(route('locations.insights'))
        ->assertOk()
        ->assertSee('Dhaka')
        ->assertSee('5')
        ->assertDontSee('Gazipur')
        ->assertDontSee('Khulna');
});

it('captures coarse location and rejects mismatched division and district', function (): void {
    $this->seed(LocationSeeder::class);

    $dhaka = Division::query()->where('name_en', 'Dhaka')->firstOrFail();
    $khulna = Division::query()->where('name_en', 'Khulna')->firstOrFail();
    $gazipur = District::query()->where('name_en', 'Gazipur')->firstOrFail();

    $this->post(route('reports.step1'), locationReportStepOne([
        'division_id' => $khulna->id,
        'district_id' => $gazipur->id,
    ]))->assertSessionHasErrors('district_id');

    expect(ReportDraft::query()->count())->toBe(0);

    $this->post(route('reports.step1'), locationReportStepOne([
        'district_id' => $gazipur->id,
    ]))->assertRedirect(route('reports.contact'));

    $draft = ReportDraft::query()->firstOrFail();

    expect($draft->data['division_id'])->toBe($dhaka->id)
        ->and($draft->data['district_id'])->toBe($gazipur->id);
});

it('authorizes the location reference browser when enabled', function (): void {
    config()->set('location.enabled', true);
    $this->seed(AccessSeeder::class);
    $this->seed(LocationSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('super_admin');
    $support = User::factory()->create();
    $support->assignRole('support_agent');
    $auditor = User::factory()->create();
    $auditor->assignRole('auditor');

    expect(Gate::forUser($admin)->allows('viewAny', Division::class))->toBeTrue()
        ->and(Gate::forUser($auditor)->allows('viewAny', Division::class))->toBeTrue()
        ->and(Gate::forUser($support)->allows('viewAny', Division::class))->toBeFalse()
        ->and(Gate::forUser($auditor)->allows('update', Division::query()->firstOrFail()))->toBeFalse();

    $this->actingAs($admin)->get('/staff/divisions')->assertOk()->assertSee('Dhaka');
    $this->actingAs($support)->get('/staff/divisions')->assertForbidden();
});

it('hides the location reference browser when disabled', function (): void {
    config()->set('location.enabled', false);
    $this->seed(AccessSeeder::class);
    $this->seed(LocationSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('super_admin');

    $this->actingAs($admin)->get('/staff/divisions')->assertForbidden();
});
