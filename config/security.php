<?php

declare(strict_types=1);

return [
    'headers' => [
        'x_content_type_options' => 'nosniff',
        'referrer_policy' => 'strict-origin-when-cross-origin',
        'permissions_policy' => 'camera=(), microphone=(), geolocation=()',
        'x_frame_options' => 'DENY',
        'cross_origin_opener_policy' => 'same-origin',
        'cross_origin_resource_policy' => 'same-origin',
    ],

    'csp' => [
        'enabled' => (bool) env('SECURITY_CSP_ENABLED', true),
        'connect_src' => env('APP_ENV') === 'local'
            ? [
                "'self'",
                'http://localhost:5173',
                'ws://localhost:5173',
                'http://127.0.0.1:5173',
                'ws://127.0.0.1:5173',
                'http://[::1]:5173',
                'ws://[::1]:5173',
            ]
            : ["'self'"],
    ],

    'two_factor' => [
        'require_for_privileged' => (bool) env('SECURITY_REQUIRE_2FA', true),
        'roles' => [
            'super_admin',
            'administrator',
            'partner_manager',
            'auditor',
            'moderator',
            'senior_moderator',
            'investigator',
            'lead_investigator',
            'analyst',
            'evidence_officer',
            'support_agent',
            'content_editor',
        ],
    ],

    'privacy' => [
        'request_sla_days' => (int) env('PRIVACY_REQUEST_SLA_DAYS', 30),
        'anonymize_after_days' => (int) env('PRIVACY_ANONYMIZE_AFTER_DAYS', 30),
    ],
];
