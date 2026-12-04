<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final readonly class EvidenceService
{
    public function __construct(private AuditLogger $audit) {}

    public function upload(Report $report, UploadedFile $file, ?User $uploader): EvidenceFile
    {
        $contents = $file->get();
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $path = 'evidence/'.now()->format('Y/m').'/'.Str::ulid().'.'.$extension;

        Storage::disk('evidence')->put($path, $contents, ['visibility' => 'private']);

        $evidence = EvidenceFile::query()->create([
            'report_id' => $report->getKey(),
            'uploader_id' => $uploader?->getKey(),
            'disk' => 'evidence',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'size_bytes' => $file->getSize(),
            'sha256' => hash('sha256', $contents),
            'scan_status' => EvidenceFile::SCAN_CLEAN,
            'status' => EvidenceFile::STATUS_ACTIVE,
            'metadata' => ['validated_mime' => $file->getMimeType()],
        ]);

        $this->audit->record('evidence.uploaded', $evidence, after: [
            'report' => $report->reference,
            'sha256' => $evidence->sha256,
            'original_name' => $evidence->original_name,
        ]);

        return $evidence;
    }

    public function download(EvidenceFile $evidence): BinaryFileResponse
    {
        if (! $evidence->isDownloadable()) {
            abort(404);
        }

        $this->audit->record('evidence.downloaded', $evidence, after: [
            'report' => $evidence->report->reference,
            'sha256' => $evidence->sha256,
        ]);

        $path = Storage::disk($evidence->disk)->path($evidence->path);

        return Response::file($path, [
            'Content-Type' => $evidence->mime_type,
            'Content-Disposition' => 'inline; filename="'.addslashes($evidence->original_name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function quarantine(EvidenceFile $evidence, User $actor, string $reason): EvidenceFile
    {
        $before = ['status' => $evidence->status];
        $evidence->forceFill([
            'status' => EvidenceFile::STATUS_QUARANTINED,
            'scan_status' => 'quarantined',
        ])->save();

        $this->audit->record('evidence.quarantined', $evidence, before: $before, after: [
            'status' => $evidence->status,
        ], reason: $reason);

        return $evidence->refresh();
    }
}
