<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $normalized
 * @property string $masked
 * @property string $type
 * @property string|null $operator
 * @property string $status
 * @property int $report_count
 * @property int $verified_report_count
 * @property Carbon|null $last_reported_at
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class NumberProfile extends Model
{
    protected $table = 'numbers';

    public const TYPE_MOBILE = 'mobile';

    public const STATUS_NO_REPORTS = 'no_reports';

    public const STATUS_REPORTED = 'reported';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_DISPUTED = 'disputed';

    public const STATUS_CLEARED = 'cleared';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'normalized',
        'masked',
        'type',
        'operator',
        'status',
        'report_count',
        'verified_report_count',
        'last_reported_at',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_reported_at' => 'datetime',
            'metadata' => 'array',
            'report_count' => 'integer',
            'verified_report_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $number): void {
            $number->public_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return HasMany<NumberEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(NumberEvent::class, 'number_id');
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_NO_REPORTS => 'No reports',
            self::STATUS_REPORTED => 'Reported',
            self::STATUS_UNDER_REVIEW => 'Under review',
            self::STATUS_VERIFIED => 'Verified incident',
            self::STATUS_DISPUTED => 'Disputed',
            self::STATUS_CLEARED => 'Cleared',
        ];
    }
}
