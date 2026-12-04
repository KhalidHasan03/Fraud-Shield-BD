<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Intelligence\Data\RiskEvaluation;
use App\Modules\Intelligence\Data\RiskSubject;
use App\Modules\Intelligence\Models\RiskSignal;
use App\Modules\Intelligence\Models\RiskSignalLink;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Reporting\Models\Report;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final readonly class RiskSignalService
{
    public function __construct(
        private RuleRegistry $rules,
        private AuditLogger $audit,
    ) {}

    public function enabled(): bool
    {
        return (bool) config('intelligence.enabled', false);
    }

    /**
     * @return list<RiskSignal>
     */
    public function evaluate(RiskSubject $subject): array
    {
        if (! $this->enabled()) {
            return [];
        }

        return DB::transaction(function () use ($subject): array {
            /** @var list<RiskSignal> $signals */
            $signals = [];

            foreach ($this->rules->rules() as $rule) {
                $existing = RiskSignal::query()
                    ->where('rule_key', $rule->key())
                    ->where('subject_type', $subject->type)
                    ->where('subject_id', $subject->id)
                    ->whereIn('status', [RiskSignal::STATUS_NEW, RiskSignal::STATUS_REVIEWING])
                    ->first();

                if ($existing instanceof RiskSignal) {
                    $signals[] = $existing;

                    continue;
                }

                $evaluation = $rule->evaluate($subject);

                if (! $evaluation instanceof RiskEvaluation) {
                    continue;
                }

                $signal = RiskSignal::query()->create([
                    'rule_key' => $rule->key(),
                    'subject_type' => $subject->type,
                    'subject_id' => $subject->id,
                    'severity' => $evaluation->severity,
                    'score' => $evaluation->score,
                    'explanation' => $evaluation->explanation,
                    'status' => RiskSignal::STATUS_NEW,
                    'metadata' => $evaluation->metadata === [] ? null : $evaluation->metadata,
                ]);

                foreach ($evaluation->links as $link) {
                    RiskSignalLink::query()->create([
                        'risk_signal_id' => $signal->getKey(),
                        'linkable_type' => $link['type'],
                        'linkable_id' => $link['id'],
                        'weight' => $link['weight'] ?? 1,
                    ]);
                }

                $this->audit->record('intelligence.signal_created', $signal, after: [
                    'rule_key' => $rule->key(),
                    'subject_type' => $subject->type,
                    'subject_id' => $subject->id,
                    'severity' => $evaluation->severity,
                    'score' => $evaluation->score,
                    'status' => RiskSignal::STATUS_NEW,
                ]);

                $signals[] = $signal;
            }

            return $signals;
        });
    }

    /**
     * @return list<RiskSignal>
     */
    public function evaluateNumber(NumberProfile $number): array
    {
        $channels = (int) Report::query()
            ->where('number_profile_id', $number->getKey())
            ->whereNotNull('channel')
            ->distinct()
            ->count('channel');

        return $this->evaluate(new RiskSubject(
            type: 'number',
            id: (int) $number->getKey(),
            attributes: [
                'verified_reports' => $number->verified_report_count,
                'reports' => $number->report_count,
                'channels' => $channels,
            ],
        ));
    }

    public function review(RiskSignal $signal, User $actor, string $decision, string $reason): RiskSignal
    {
        $decision = mb_strtolower(trim($decision));
        $reason = trim($reason);

        if (! in_array($decision, [RiskSignal::STATUS_CONFIRMED, RiskSignal::STATUS_DISMISSED], true)) {
            throw new InvalidArgumentException('A risk signal can only be confirmed or dismissed.');
        }

        if ($reason === '') {
            throw new InvalidArgumentException('Reviewing a risk signal requires a reason.');
        }

        if (! $signal->isPending()) {
            throw new InvalidArgumentException('This risk signal has already been reviewed.');
        }

        return DB::transaction(function () use ($signal, $actor, $decision, $reason): RiskSignal {
            $before = ['status' => $signal->status];

            $signal->forceFill([
                'status' => $decision,
                'reviewed_by' => $actor->getKey(),
                'reviewed_at' => now(),
                'review_reason' => $reason,
            ])->save();

            $this->audit->record(
                'intelligence.signal_reviewed',
                $signal,
                before: $before,
                after: ['status' => $signal->status],
                reason: $reason,
            );

            return $signal->refresh();
        });
    }
}
