<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Evidence\Services\EvidenceService;
use App\Modules\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('stores reporter evidence privately and audits the upload', function (): void {
    Storage::fake('evidence');

    $report = makeReportRecord();

    $response = $this->withSession(['reports.access.'.$report->public_id => true])
        ->post(route('reports.evidence.store', $report), [
            'file' => UploadedFile::fake()->image('receipt.jpg'),
        ]);

    $response->assertRedirect();

    $evidence = EvidenceFile::query()->firstOrFail();

    expect($evidence->report_id)->toBe($report->getKey())
        ->and($evidence->disk)->toBe('evidence')
        ->and($evidence->status)->toBe(EvidenceFile::STATUS_ACTIVE)
        ->and($evidence->scan_status)->toBe(EvidenceFile::SCAN_CLEAN)
        ->and($evidence->sha256)->toHaveLength(64);

    Storage::disk('evidence')->assertExists($evidence->path);
    expect(AuditEvent::query()->where('action', 'evidence.uploaded')->exists())->toBeTrue();
});

it('requires report access before uploading evidence', function (): void {
    Storage::fake('evidence');

    $report = makeReportRecord();

    $this->post(route('reports.evidence.store', $report), [
        'file' => UploadedFile::fake()->image('receipt.jpg'),
    ])->assertForbidden();

    expect(EvidenceFile::query()->count())->toBe(0);
});

it('serves evidence only through signed download links and audits downloads', function (): void {
    Storage::fake('evidence');

    $report = makeReportRecord();
    $file = EvidenceFile::query()->create([
        'report_id' => $report->getKey(),
        'disk' => 'evidence',
        'path' => 'evidence/2026/12/test.jpg',
        'original_name' => 'test.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 10,
        'sha256' => hash('sha256', 'test'),
        'scan_status' => EvidenceFile::SCAN_CLEAN,
        'status' => EvidenceFile::STATUS_ACTIVE,
    ]);

    Storage::disk('evidence')->put($file->path, 'test-bytes');

    $this->get(route('evidence.download', $file))->assertForbidden();

    $this->get($file->signedDownloadUrl())
        ->assertOk()
        ->assertHeader('content-type', 'image/jpeg');

    expect(AuditEvent::query()->where('action', 'evidence.downloaded')->exists())->toBeTrue();
});

it('blocks downloads after quarantine', function (): void {
    Storage::fake('evidence');

    $report = makeReportRecord();
    $officer = User::factory()->create();
    $file = EvidenceFile::query()->create([
        'report_id' => $report->getKey(),
        'disk' => 'evidence',
        'path' => 'evidence/2026/12/quarantine.jpg',
        'original_name' => 'quarantine.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 10,
        'sha256' => hash('sha256', 'quarantine'),
        'scan_status' => EvidenceFile::SCAN_CLEAN,
        'status' => EvidenceFile::STATUS_ACTIVE,
    ]);

    Storage::disk('evidence')->put($file->path, 'test-bytes');

    app(EvidenceService::class)->quarantine($file, $officer, 'Suspicious content');

    $this->get($file->refresh()->signedDownloadUrl())->assertNotFound();

    expect($file->status)->toBe(EvidenceFile::STATUS_QUARANTINED)
        ->and(AuditEvent::query()->where('action', 'evidence.quarantined')->exists())->toBeTrue();
});

it('shows evidence files to evidence officers in the staff panel', function (): void {
    $this->seed(AccessSeeder::class);

    $officer = User::factory()->create();
    $officer->assignRole('evidence_officer');

    $report = makeReportRecord();
    $file = EvidenceFile::query()->create([
        'report_id' => $report->getKey(),
        'disk' => 'evidence',
        'path' => 'evidence/2026/12/panel.jpg',
        'original_name' => 'panel.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 10,
        'sha256' => hash('sha256', 'panel'),
        'scan_status' => EvidenceFile::SCAN_CLEAN,
        'status' => EvidenceFile::STATUS_ACTIVE,
    ]);

    $this->actingAs($officer)
        ->get(route('filament.staff.resources.evidence-files.index'))
        ->assertOk();

    $this->actingAs($officer)
        ->get(route('filament.staff.resources.evidence-files.view', ['record' => $file->getRouteKey()]))
        ->assertOk()
        ->assertSee('panel.jpg');
});
