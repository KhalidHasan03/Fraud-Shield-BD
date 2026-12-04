<?php

declare(strict_types=1);

use App\Modules\Intelligence\Rules\MultiChannelReportsRule;
use App\Modules\Intelligence\Rules\RepeatedVerifiedReportsRule;

return [
    'rules' => [
        RepeatedVerifiedReportsRule::class,
        MultiChannelReportsRule::class,
    ],
];
