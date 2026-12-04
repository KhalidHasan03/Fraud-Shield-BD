<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('LOCATION_ENABLED', false),

    'aggregate_minimum_group_size' => (int) env('LOCATION_AGGREGATE_MINIMUM_GROUP_SIZE', 5),
];
