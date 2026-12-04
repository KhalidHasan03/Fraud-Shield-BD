<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $name
 * @property string $slug
 * @property string $type
 * @property string $status
 * @property string|null $registration_number
 * @property string|null $website
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property string|null $agreement_reference
 * @property Carbon|null $verified_at
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Organization extends Model
{
    use SoftDeletes;

    public const TYPE_MFS = 'mfs';

    public const TYPE_TELECOM = 'telecom';

    public const TYPE_BANK = 'bank';

    public const TYPE_LAW_ENFORCEMENT = 'law_enforcement';

    public const TYPE_NGO = 'ngo';

    public const TYPE_GOVERNMENT = 'government';

    public const TYPE_OTHER = 'other';

    public const STATUS_PENDING = 'pending';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_ARCHIVED = 'archived';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'type',
        'status',
        'registration_number',
        'website',
        'contact_email',
        'contact_phone',
        'agreement_reference',
        'verified_at',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $organization): void {
            $organization->public_id ??= (string) Str::ulid();
            $organization->slug ??= Str::slug($organization->name);
        });
    }

    /**
     * @return HasMany<OrganizationMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            self::TYPE_MFS => 'Mobile financial service',
            self::TYPE_TELECOM => 'Telecom operator',
            self::TYPE_BANK => 'Bank',
            self::TYPE_LAW_ENFORCEMENT => 'Law enforcement',
            self::TYPE_NGO => 'NGO / support organization',
            self::TYPE_GOVERNMENT => 'Government',
            self::TYPE_OTHER => 'Other',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_SUSPENDED => 'Suspended',
            self::STATUS_ARCHIVED => 'Archived',
        ];
    }
}
