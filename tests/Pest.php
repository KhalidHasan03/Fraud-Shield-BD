<?php

use App\Modules\Reporting\Models\Report;
use Illuminate\Support\Str;
use Tests\TestCase;

uses(TestCase::class)->in('Feature', 'Unit');

beforeEach(function (): void {
    $this->withoutVite();
});

/**
 * @param  array<string, mixed>  $overrides
 */
function makeReportRecord(array $overrides = []): Report
{
    return Report::query()->create(array_merge([
        'reference' => 'FSB-TEST-'.strtoupper(Str::random(6)),
        'idempotency_key' => (string) Str::ulid(),
        'fingerprint' => hash('sha256', (string) Str::ulid()),
        'status' => Report::STATUS_SUBMITTED,
        'incident_type' => 'mobile_money',
        'normalized_number' => '01712345678',
        'title' => 'Test fraud report',
        'description' => str_repeat('A detailed description of the incident. ', 2),
        'contact_name' => 'Test Reporter',
        'contact_email' => 'reporter@example.com',
        'submitted_at' => now(),
    ], $overrides));
}
