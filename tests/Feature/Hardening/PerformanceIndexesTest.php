<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('adds indexes for hot query paths', function (string $table, array $expected): void {
    $indexes = collect(Schema::getIndexes($table))->pluck('name')->all();

    foreach ($expected as $index) {
        expect($indexes)->toContain($index);
    }
})->with([
    ['reports', [
        'reports_number_status_created_idx',
        'reports_fingerprint_created_idx',
        'reports_reporter_created_idx',
        'reports_status_created_idx',
    ]],
    ['audit_events', ['audit_events_action_created_idx', 'audit_events_created_at_idx']],
    ['users', ['users_status_updated_idx']],
    ['evidence_files', ['evidence_files_report_status_idx']],
    ['webhook_deliveries', ['webhook_deliveries_status_created_idx']],
]);
