<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('INTELLIGENCE_ENABLED', false),

    'minimum_group_size' => (int) env('INTELLIGENCE_MINIMUM_GROUP_SIZE', 5),
];
