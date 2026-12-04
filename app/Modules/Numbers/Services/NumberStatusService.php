<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Reporting\Models\Report;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final readonly class NumberStatusService
{
    public function __construct(private AuditLogger $audit) {}

    public function change(
        NumberProfile $number,
        string $status,
        User $actor,
        string $reason,
        ?Report $report = null,
    ): NumberProfile {
        $reason = trim($reason);

        if ($reason === '') {
            throw new InvalidArgumentException('Number status changes require a reason.');
        }

        if (! array_key_exists($status, NumberProfile::statuses())) {
            throw new InvalidArgumentException('Unknown number status.');
        }

        if ($number->status === $status) {
            return $number;
        }

        if (! in_array($status, $this->transitions()[$number->status] ?? [], true)) {
            throw new InvalidArgumentException('Invalid number status transition.');
        }

        return DB::transaction(function () use ($number, $status, $actor, $reason, $report): NumberProfile {
            $before = $number->status;
            $number->forceFill(['status' => $status])->save();

            $number->events()->create([
                'event_type' => 'status_changed',
                'from_status' => $before,
                'to_status' => $status,
                'actor_id' => $actor->getKey(),
                'summary' => $reason,
                'metadata' => [
                    'reason' => $reason,
                    'report_reference' => $report?->reference,
                ],
            ]);

            $this->audit->record(
                'number.status_changed',
                $number,
                ['status' => $before],
                ['status' => $status, 'report_reference' => $report?->reference],
                $reason,
            );

            return $number->refresh();
        });
    }

    /**
     * @return array<string, list<string>>
     */
    private function transitions(): array
    {
        return [
            NumberProfile::STATUS_NO_REPORTS => [NumberProfile::STATUS_REPORTED],
            NumberProfile::STATUS_REPORTED => [
                NumberProfile::STATUS_UNDER_REVIEW,
                NumberProfile::STATUS_VERIFIED,
                NumberProfile::STATUS_DISPUTED,
                NumberProfile::STATUS_CLEARED,
            ],
            NumberProfile::STATUS_UNDER_REVIEW => [
                NumberProfile::STATUS_REPORTED,
                NumberProfile::STATUS_VERIFIED,
                NumberProfile::STATUS_DISPUTED,
                NumberProfile::STATUS_CLEARED,
            ],
            NumberProfile::STATUS_VERIFIED => [
                NumberProfile::STATUS_UNDER_REVIEW,
                NumberProfile::STATUS_DISPUTED,
                NumberProfile::STATUS_CLEARED,
            ],
            NumberProfile::STATUS_DISPUTED => [
                NumberProfile::STATUS_VERIFIED,
                NumberProfile::STATUS_CLEARED,
                NumberProfile::STATUS_UNDER_REVIEW,
            ],
            NumberProfile::STATUS_CLEARED => [
                NumberProfile::STATUS_REPORTED,
                NumberProfile::STATUS_UNDER_REVIEW,
            ],
        ];
    }
}
