<?php

declare(strict_types=1);

use App\Modules\Numbers\Models\NumberProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the public number check form', function (): void {
    $this->get(route('numbers.check'))
        ->assertOk()
        ->assertSee(__('numbers.title'))
        ->assertSee(__('numbers.disclaimer'));
});

it('rejects invalid numbers with a validation error', function (): void {
    $this->from(route('numbers.check'))
        ->post(route('numbers.lookup'), ['number' => '12345'])
        ->assertRedirect(route('numbers.check'))
        ->assertSessionHasErrors('number');
});

it('returns a privacy-safe result when no reports exist', function (): void {
    $this->post(route('numbers.lookup'), ['number' => '01712345678'])
        ->assertOk()
        ->assertSee('017****5678')
        ->assertSee(__('numbers.statuses.no_reports'))
        ->assertDontSee('01712345678');
});

it('rate limits repeated lookups', function (): void {
    for ($attempt = 0; $attempt < 20; $attempt++) {
        $this->post(route('numbers.lookup'), ['number' => '01712345678'])->assertOk();
    }

    $this->post(route('numbers.lookup'), ['number' => '01712345678'])
        ->assertTooManyRequests();
});

it('does not expose exact report counts publicly', function (): void {
    NumberProfile::query()->create([
        'normalized' => '01712345678',
        'masked' => '017****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'operator' => 'Grameenphone',
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 42,
        'verified_report_count' => 3,
        'last_reported_at' => now(),
    ]);

    $this->post(route('numbers.lookup'), ['number' => '01712345678'])
        ->assertOk()
        ->assertSee('017****5678')
        ->assertSee(__('numbers.statuses.reported'))
        ->assertDontSee('01712345678')
        ->assertDontSeeText('42');
});
