<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Models;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property int $report_id
 * @property int|null $uploader_id
 * @property string $disk
 * @property string $path
 * @property string $original_name
 * @property string $mime_type
 * @property int $size_bytes
 * @property string $sha256
 * @property string $scan_status
 * @property string $status
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class EvidenceFile extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_QUARANTINED = 'quarantined';

    public const SCAN_CLEAN = 'clean';

    public const SCAN_PENDING = 'pending';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'report_id',
        'uploader_id',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
        'sha256',
        'scan_status',
        'status',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $file): void {
            $file->public_id ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    /**
     * @return BelongsTo<Report, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function isDownloadable(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->scan_status === self::SCAN_CLEAN;
    }

    public function signedDownloadUrl(int $minutes = 15): string
    {
        return URL::temporarySignedRoute(
            'evidence.download',
            now()->addMinutes($minutes),
            ['evidence' => $this->getRouteKey()],
        );
    }

    public function deleteFile(): void
    {
        Storage::disk($this->disk)->delete($this->path);
    }
}
