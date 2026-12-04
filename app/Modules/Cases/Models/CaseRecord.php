<?php

declare(strict_types=1);

namespace App\Modules\Cases\Models;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $reference
 * @property string $title
 * @property string|null $summary
 * @property string $status
 * @property string $priority
 * @property int|null $lead_investigator_id
 * @property int $opened_by
 * @property Carbon $opened_at
 * @property Carbon|null $triaged_at
 * @property Carbon|null $resolved_at
 * @property Carbon|null $closed_at
 * @property Carbon|null $archived_at
 * @property string|null $outcome
 * @property string|null $closure_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class CaseRecord extends Model
{
    use SoftDeletes;

    protected $table = 'cases';

    public const STATUS_OPEN = 'open';

    public const STATUS_TRIAGED = 'triaged';

    public const STATUS_INVESTIGATING = 'investigating';

    public const STATUS_PENDING_PARTNER = 'pending_partner';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_ARCHIVED = 'archived';

    public const PRIORITY_LOW = 'low';

    public const PRIORITY_NORMAL = 'normal';

    public const PRIORITY_HIGH = 'high';

    public const PRIORITY_CRITICAL = 'critical';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'title',
        'summary',
        'status',
        'priority',
        'lead_investigator_id',
        'opened_by',
        'opened_at',
        'triaged_at',
        'resolved_at',
        'closed_at',
        'archived_at',
        'outcome',
        'closure_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'triaged_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $case): void {
            $case->public_id ??= (string) Str::ulid();
            $case->reference ??= self::generateReference();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'FS-C-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::withTrashed()->where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function leadInvestigator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lead_investigator_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    /**
     * @return HasMany<CaseMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(CaseMember::class, 'case_id');
    }

    /**
     * @return BelongsToMany<Report, $this>
     */
    public function reports(): BelongsToMany
    {
        return $this->belongsToMany(Report::class, 'case_report', 'case_id', 'report_id')
            ->withPivot(['linked_by', 'linked_at', 'reason'])
            ->withTimestamps();
    }

    /**
     * @return HasMany<CaseNote, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(CaseNote::class, 'case_id');
    }

    /**
     * @return HasMany<CaseTimeline, $this>
     */
    public function timeline(): HasMany
    {
        return $this->hasMany(CaseTimeline::class, 'case_id');
    }

    /**
     * @return HasMany<CaseTask, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(CaseTask::class, 'case_id');
    }

    /**
     * @return HasMany<CaseReferral, $this>
     */
    public function referrals(): HasMany
    {
        return $this->hasMany(CaseReferral::class, 'case_id');
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'case_user')
            ->withPivot(['role', 'assigned_at', 'assigned_by'])
            ->withTimestamps();
    }

    public function isMutable(): bool
    {
        return ! in_array($this->status, [self::STATUS_CLOSED, self::STATUS_ARCHIVED], true);
    }

    public function hasMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->getKey())->exists();
    }

    /**
     * @param  Builder<CaseRecord>  $query
     * @return Builder<CaseRecord>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->can('cases.assign') || $user->can('cases.close') || $user->can('audit.view')) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($user): void {
            $builder->where('lead_investigator_id', $user->getKey())
                ->orWhereHas('members', fn (Builder $member) => $member->where('user_id', $user->getKey()));
        });
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_OPEN => 'Open',
            self::STATUS_TRIAGED => 'Triaged',
            self::STATUS_INVESTIGATING => 'Investigating',
            self::STATUS_PENDING_PARTNER => 'Pending partner',
            self::STATUS_RESOLVED => 'Resolved',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_ARCHIVED => 'Archived',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function priorities(): array
    {
        return [
            self::PRIORITY_LOW => 'Low',
            self::PRIORITY_NORMAL => 'Normal',
            self::PRIORITY_HIGH => 'High',
            self::PRIORITY_CRITICAL => 'Critical',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function outcomes(): array
    {
        return [
            'substantiated' => 'Substantiated',
            'partially_substantiated' => 'Partially substantiated',
            'insufficient_evidence' => 'Insufficient evidence',
            'referred' => 'Referred to partner',
            'duplicate' => 'Duplicate',
            'other' => 'Other',
        ];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function transitions(): array
    {
        return [
            self::STATUS_OPEN => [self::STATUS_TRIAGED],
            self::STATUS_TRIAGED => [self::STATUS_INVESTIGATING],
            self::STATUS_INVESTIGATING => [self::STATUS_PENDING_PARTNER, self::STATUS_RESOLVED, self::STATUS_CLOSED],
            self::STATUS_PENDING_PARTNER => [self::STATUS_INVESTIGATING, self::STATUS_RESOLVED, self::STATUS_CLOSED],
            self::STATUS_RESOLVED => [self::STATUS_CLOSED],
            self::STATUS_CLOSED => [self::STATUS_ARCHIVED],
            self::STATUS_ARCHIVED => [],
        ];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::transitions()[$this->status] ?? [], true);
    }
}
