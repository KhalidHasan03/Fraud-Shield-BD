<?php

declare(strict_types=1);

namespace App\Modules\Partners\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $partner_client_id
 * @property string $method
 * @property string $path
 * @property int $status_code
 * @property string|null $request_id
 * @property string|null $ip_address
 * @property string|null $idempotency_key
 * @property Carbon|null $created_at
 */
class PartnerRequest extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'partner_client_id',
        'method',
        'path',
        'status_code',
        'request_id',
        'ip_address',
        'idempotency_key',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<PartnerClient, $this>
     */
    public function partnerClient(): BelongsTo
    {
        return $this->belongsTo(PartnerClient::class);
    }
}
