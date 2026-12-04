<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Models;

use App\Modules\Identity\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $number_id
 * @property string $event_type
 * @property string|null $from_status
 * @property string|null $to_status
 * @property int|null $actor_id
 * @property string|null $summary
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 */
class NumberEvent extends Model
{
    public const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'number_id',
        'event_type',
        'from_status',
        'to_status',
        'actor_id',
        'summary',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<NumberProfile, $this>
     */
    public function number(): BelongsTo
    {
        return $this->belongsTo(NumberProfile::class, 'number_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
