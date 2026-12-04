<?php

declare(strict_types=1);

namespace App\Modules\Partners\Models;

use App\Modules\Identity\Models\User;
use App\Modules\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $provider
 * @property int|null $organization_id
 * @property string $status
 * @property string $authorization_reference
 * @property array<int, string>|null $scopes
 * @property string|null $notes
 * @property Carbon|null $reviewed_at
 * @property int|null $authorized_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class IntegrationAuthorization extends Model
{
    public const PROVIDER_MFS = 'mfs';

    public const PROVIDER_TELECOM = 'telecom';

    public const PROVIDER_BANK = 'bank';

    public const PROVIDER_LAW_ENFORCEMENT = 'law_enforcement';

    public const STATUS_PENDING = 'pending';

    public const STATUS_AUTHORIZED = 'authorized';

    public const STATUS_REVOKED = 'revoked';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'provider',
        'organization_id',
        'status',
        'authorization_reference',
        'scopes',
        'notes',
        'reviewed_at',
        'authorized_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scopes' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $authorization): void {
            $authorization->public_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function authorizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function isAuthorized(): bool
    {
        return $this->status === self::STATUS_AUTHORIZED;
    }

    /**
     * @return array<string, string>
     */
    public static function providers(): array
    {
        return [
            self::PROVIDER_MFS => 'Mobile financial services',
            self::PROVIDER_TELECOM => 'Telecom operator',
            self::PROVIDER_BANK => 'Bank',
            self::PROVIDER_LAW_ENFORCEMENT => 'Law enforcement',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending review',
            self::STATUS_AUTHORIZED => 'Authorized',
            self::STATUS_REVOKED => 'Revoked',
        ];
    }
}
