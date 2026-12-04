<?php

declare(strict_types=1);

namespace App\Modules\Cases\Models;

use App\Modules\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property int $case_id
 * @property int|null $author_id
 * @property string $body
 * @property string $visibility
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CaseNote extends Model
{
    public const VISIBILITY_CASE = 'case';

    public const VISIBILITY_LEAD = 'lead_only';

    public const VISIBILITY_ADMIN = 'admin';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'case_id',
        'author_id',
        'body',
        'visibility',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $note): void {
            $note->public_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return BelongsTo<CaseRecord, $this>
     */
    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseRecord::class, 'case_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @param  Builder<CaseNote>  $query
     * @return Builder<CaseNote>
     */
    public function scopeVisibleTo(Builder $query, User $user, CaseRecord $case): Builder
    {
        if ($user->hasAnyRole(['super_admin', 'administrator'])) {
            return $query;
        }

        if ($case->lead_investigator_id === $user->getKey() || $user->can('cases.assign')) {
            return $query->whereIn('visibility', [self::VISIBILITY_CASE, self::VISIBILITY_LEAD]);
        }

        return $query->where('visibility', self::VISIBILITY_CASE);
    }

    /**
     * @return array<string, string>
     */
    public static function visibilities(): array
    {
        return [
            self::VISIBILITY_CASE => 'Case members',
            self::VISIBILITY_LEAD => 'Lead only',
            self::VISIBILITY_ADMIN => 'Administrators only',
        ];
    }
}
