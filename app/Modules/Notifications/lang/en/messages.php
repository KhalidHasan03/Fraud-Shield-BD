<?php

declare(strict_types=1);

return [
    'greeting' => 'Hello,',
    'report' => [
        'subject' => 'Update on report :reference',
        'intro' => 'There is an update on report :reference.',
        'action' => 'View report status',
        'privacy' => 'For your privacy, this message does not include evidence or case details.',
        'status' => 'The report status is now: :status.',
    ],
    'case' => [
        'subject' => 'Update on case :reference',
        'intro' => 'There is an update on case :reference.',
        'action' => 'Open case workspace',
        'privacy' => 'This message contains no reporter identity or evidence details.',
        'status' => 'The case status is now: :status.',
        'assigned' => 'You have been assigned to this case.',
    ],
];
