<?php

declare(strict_types=1);

namespace App\Modules\Cases\Models;

use App\Modules\Identity\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $case_id
 * @property int $user_id
 * @property string $role
 * @property Carbon|null $assigned_at
 * @property int|null $assigned_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CaseMember extends Model
{
    protected $table = 'case_user';

    public const ROLE_LEAD = 'lead';

    public const ROLE_INVESTIGATOR = 'investigator';

    public const ROLE_ANALYST = 'analyst';

    public const ROLE_OBSERVER = 'observer';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'case_id',
        'user_id',
        'role',
        'assigned_at',
        'assigned_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
        ];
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
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * @return array<string, string>
     */
    public static function roles(): array
    {
        return [
            self::ROLE_LEAD => 'Lead',
            self::ROLE_INVESTIGATOR => 'Investigator',
            self::ROLE_ANALYST => 'Analyst',
            self::ROLE_OBSERVER => 'Observer',
        ];
    }
}
