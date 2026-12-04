<?php

declare(strict_types=1);

namespace App\Modules\Partners\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $partner_client_id
 * @property string $endpoint
 * @property string $idempotency_key
 * @property string $request_hash
 * @property array<string, mixed> $response_body
 * @property int $status_code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class PartnerOperation extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'partner_client_id',
        'endpoint',
        'idempotency_key',
        'request_hash',
        'response_body',
        'status_code',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'response_body' => 'array',
            'status_code' => 'integer',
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
