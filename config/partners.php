<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('PARTNERS_ENABLED', false),

    'mock_only' => (bool) env('PARTNERS_MOCK_ONLY', true),

    'real_integrations_enabled' => (bool) env('PARTNERS_REAL_INTEGRATIONS_ENABLED', false),

    'minimum_group_size' => (int) env('PARTNERS_MINIMUM_GROUP_SIZE', 5),

    'webhook_tolerance_seconds' => (int) env('PARTNERS_WEBHOOK_TOLERANCE_SECONDS', 300),

    'webhook_retry_hours' => (int) env('PARTNERS_WEBHOOK_RETRY_HOURS', 24),

    'idempotency_ttl_hours' => (int) env('PARTNERS_IDEMPOTENCY_TTL_HOURS', 24),

    'rate_limits' => [
        'reads' => (int) env('PARTNERS_RATE_LIMIT_READS', 120),
        'writes' => (int) env('PARTNERS_RATE_LIMIT_WRITES', 30),
    ],

    'scopes' => [
        'numbers:read' => 'Read masked number status for authorized use',
        'reports:write' => 'Submit a partner-originated report',
        'reports:read' => 'Read reports created by the same partner',
        'cases:read' => 'Read scoped case summaries',
        'referrals:write' => 'Respond to or update a referral',
        'webhooks:manage' => 'Manage webhook subscriptions',
        'stats:read' => 'Read approved aggregate statistics',
    ],
];
