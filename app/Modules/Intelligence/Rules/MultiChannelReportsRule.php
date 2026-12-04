<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Rules;

use App\Modules\Intelligence\Contracts\RiskRule;
use App\Modules\Intelligence\Data\RiskEvaluation;
use App\Modules\Intelligence\Data\RiskSubject;
use App\Modules\Intelligence\Models\RiskSignal;

final class MultiChannelReportsRule implements RiskRule
{
    public function key(): string
    {
        return 'multi_channel_reports';
    }

    public function name(): string
    {
        return 'Reports across multiple channels';
    }

    public function evaluate(RiskSubject $subject): ?RiskEvaluation
    {
        $channels = $subject->count('channels');

        if ($channels < 2) {
            return null;
        }

        return new RiskEvaluation(
            severity: $channels >= 3 ? RiskSignal::SEVERITY_HIGH : RiskSignal::SEVERITY_MEDIUM,
            score: min(100, $channels * 20),
            explanation: 'Reports reference '.$channels.' distinct contact channels for this subject.',
            metadata: ['channels' => $channels],
        );
    }
}
