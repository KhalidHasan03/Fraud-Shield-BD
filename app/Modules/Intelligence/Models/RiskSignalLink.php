<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $risk_signal_id
 * @property string $linkable_type
 * @property int $linkable_id
 * @property float $weight
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class RiskSignalLink extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'risk_signal_id',
        'linkable_type',
        'linkable_id',
        'weight',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'linkable_id' => 'integer',
            'weight' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<RiskSignal, $this>
     */
    public function riskSignal(): BelongsTo
    {
        return $this->belongsTo(RiskSignal::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }
}
