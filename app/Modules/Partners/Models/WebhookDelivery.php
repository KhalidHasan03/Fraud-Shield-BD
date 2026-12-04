<?php

declare(strict_types=1);

namespace App\Modules\Partners\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $partner_client_id
 * @property string $delivery_id
 * @property string $event
 * @property string $url
 * @property string $status
 * @property int $attempts
 * @property Carbon|null $next_attempt_at
 * @property string|null $last_error
 * @property Carbon|null $delivered_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class WebhookDelivery extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_FAILED = 'failed';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'partner_client_id',
        'delivery_id',
        'event',
        'url',
        'status',
        'attempts',
        'next_attempt_at',
        'last_error',
        'delivered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'next_attempt_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $delivery): void {
            $delivery->delivery_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return BelongsTo<PartnerClient, $this>
     */
    public function partnerClient(): BelongsTo
    {
        return $this->belongsTo(PartnerClient::class);
    }
}
