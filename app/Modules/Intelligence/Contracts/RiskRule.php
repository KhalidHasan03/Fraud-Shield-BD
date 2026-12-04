<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Contracts;

use App\Modules\Intelligence\Data\RiskEvaluation;
use App\Modules\Intelligence\Data\RiskSubject;

interface RiskRule
{
    public function key(): string;

    public function name(): string;

    public function evaluate(RiskSubject $subject): ?RiskEvaluation;
}
