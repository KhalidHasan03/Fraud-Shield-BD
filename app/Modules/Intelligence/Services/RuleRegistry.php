<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Services;

use App\Modules\Intelligence\Contracts\RiskRule;
use App\Modules\Intelligence\Models\IntelligenceRule;
use Illuminate\Support\Facades\Schema;

final class RuleRegistry
{
    /**
     * @var list<RiskRule>|null
     */
    private ?array $rules = null;

    /**
     * @return list<RiskRule>
     */
    public function rules(): array
    {
        if ($this->rules !== null) {
            return $this->rules;
        }

        $disabled = $this->disabledRuleKeys();
        $rules = [];

        foreach ((array) config('module_intelligence.rules', []) as $ruleClass) {
            if (! is_string($ruleClass) || ! class_exists($ruleClass)) {
                continue;
            }

            $rule = app($ruleClass);

            if (! $rule instanceof RiskRule || in_array($rule->key(), $disabled, true)) {
                continue;
            }

            $rules[] = $rule;
        }

        return $this->rules = $rules;
    }

    public function find(string $key): ?RiskRule
    {
        foreach ($this->rules() as $rule) {
            if ($rule->key() === $key) {
                return $rule;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function disabledRuleKeys(): array
    {
        if (! Schema::hasTable('intelligence_rules')) {
            return [];
        }

        $keys = [];

        foreach (IntelligenceRule::query()->where('enabled', false)->pluck('key')->all() as $key) {
            if (is_string($key)) {
                $keys[] = $key;
            }
        }

        return $keys;
    }
}
