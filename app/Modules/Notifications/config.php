<?php

declare(strict_types=1);

return [
    'channels' => [
        'in_app' => 'In-app',
        'mail' => 'Email',
    ],

    'events' => [
        'report_updates' => [
            'label' => 'Report updates',
            'default' => [
                'in_app' => true,
                'mail' => true,
            ],
        ],
        'case_updates' => [
            'label' => 'Case updates',
            'default' => [
                'in_app' => true,
                'mail' => true,
            ],
        ],
        'security' => [
            'label' => 'Critical security notices',
            'default' => [
                'in_app' => true,
                'mail' => true,
            ],
            'mandatory' => true,
        ],
    ],

    'sms_enabled' => false,
];
