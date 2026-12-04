<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Models;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Partners\Models\PartnerClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $reference
 * @property int|null $reporter_id
 * @property int|null $partner_client_id
 * @property string $idempotency_key
 * @property string|null $external_reference
 * @property string $fingerprint
 * @property string $status
 * @property string $incident_type
 * @property string|null $normalized_number
 * @property int|null $number_profile_id
 * @property Carbon|null $occurred_at
 * @property string $title
 * @property string $description
 * @property string|null $location
 * @property int|null $division_id
 * @property int|null $district_id
 * @property string|null $channel
 * @property float|null $amount
 * @property string $currency
 * @property string|null $contact_name
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property Carbon|null $contact_verified_at
 * @property string|null $tracking_token
 * @property int|null $duplicate_of_id
 * @property int $duplicate_hits
 * @property Carbon|null $submitted_at
 * @property Carbon|null $triaged_at
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Report extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_AWAITING_CONTACT = 'awaiting_contact_verification';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_NEEDS_INFO = 'needs_info';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_DUPLICATE = 'duplicate';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'reporter_id',
        'partner_client_id',
        'idempotency_key',
        'external_reference',
        'fingerprint',
        'status',
        'incident_type',
        'normalized_number',
        'number_profile_id',
        'occurred_at',
        'title',
        'description',
        'location',
        'division_id',
        'district_id',
        'channel',
        'amount',
        'currency',
        'contact_name',
        'contact_email',
        'contact_phone',
        'tracking_token',
        'duplicate_of_id',
        'submitted_at',
        'triaged_at',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'contact_verified_at' => 'datetime',
            'submitted_at' => 'datetime',
            'triaged_at' => 'datetime',
            'amount' => 'decimal:2',
            'partner_client_id' => 'integer',
            'division_id' => 'integer',
            'district_id' => 'integer',
            'duplicate_hits' => 'integer',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $report): void {
            $report->public_id ??= (string) Str::ulid();
            $report->tracking_token ??= Str::random(64);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * @return BelongsTo<PartnerClient, $this>
     */
    public function partnerClient(): BelongsTo
    {
        return $this->belongsTo(PartnerClient::class);
    }

    /**
     * @return BelongsTo<NumberProfile, $this>
     */
    public function numberProfile(): BelongsTo
    {
        return $this->belongsTo(NumberProfile::class, 'number_profile_id');
    }

    /**
     * @return BelongsTo<Division, $this>
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * @return BelongsTo<District, $this>
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * @return BelongsTo<Report, $this>
     */
    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duplicate_of_id');
    }

    /**
     * @return HasMany<ReportMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ReportMessage::class);
    }

    /**
     * @return HasMany<EvidenceFile, $this>
     */
    public function evidence(): HasMany
    {
        return $this->hasMany(EvidenceFile::class);
    }

    /**
     * @return BelongsToMany<CaseRecord, $this>
     */
    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(CaseRecord::class, 'case_report', 'report_id', 'case_id')
            ->withPivot(['linked_by', 'linked_at', 'reason'])
            ->withTimestamps();
    }

    public function isPubliclyVisible(): bool
    {
        return ! in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REJECTED], true);
    }

    public function maskedNumber(): ?string
    {
        if ($this->normalized_number === null) {
            return null;
        }

        return substr($this->normalized_number, 0, 3).'****'.substr($this->normalized_number, -4);
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_AWAITING_CONTACT => 'Awaiting contact verification',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_UNDER_REVIEW => 'Under review',
            self::STATUS_NEEDS_INFO => 'Needs information',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_DUPLICATE => 'Duplicate',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function incidentTypes(): array
    {
        return [
            'mobile_money' => 'Mobile money fraud',
            'phone_call' => 'Phone call scam',
            'sms' => 'SMS scam',
            'online_sale' => 'Online sale scam',
            'job_offer' => 'Fake job offer',
            'lottery' => 'Lottery or prize scam',
            'other' => 'Other',
        ];
    }
}
