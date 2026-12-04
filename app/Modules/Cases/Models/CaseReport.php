<?php

declare(strict_types=1);

namespace App\Modules\Cases\Models;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $case_id
 * @property int $report_id
 * @property int|null $linked_by
 * @property Carbon|null $linked_at
 * @property string|null $reason
 */
class CaseReport extends Model
{
    protected $table = 'case_report';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'case_id',
        'report_id',
        'linked_by',
        'linked_at',
        'reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'linked_at' => 'datetime',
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
     * @return BelongsTo<Report, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function linker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'linked_by');
    }
}
