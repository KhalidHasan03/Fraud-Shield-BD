<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Rules;

use App\Modules\Intelligence\Contracts\RiskRule;
use App\Modules\Intelligence\Data\RiskEvaluation;
use App\Modules\Intelligence\Data\RiskSubject;
use App\Modules\Intelligence\Models\RiskSignal;

final class RepeatedVerifiedReportsRule implements RiskRule
{
    public function key(): string
    {
        return 'repeated_verified_reports';
    }

    public function name(): string
    {
        return 'Repeated verified reports';
    }

    public function evaluate(RiskSubject $subject): ?RiskEvaluation
    {
        $reports = $subject->count('verified_reports');

        if ($reports < 3) {
            return null;
        }

        return new RiskEvaluation(
            severity: $reports >= 6 ? RiskSignal::SEVERITY_CRITICAL : RiskSignal::SEVERITY_HIGH,
            score: min(100, $reports * 15),
            explanation: $reports.' verified reports reference this subject.',
            metadata: ['verified_reports' => $reports],
        );
    }
}
