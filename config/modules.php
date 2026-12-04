<?php

declare(strict_types=1);

use App\Modules\Access\Providers\AccessServiceProvider;
use App\Modules\Audit\Providers\AuditServiceProvider;
use App\Modules\Cases\Providers\CasesServiceProvider;
use App\Modules\Content\Providers\ContentServiceProvider;
use App\Modules\Core\Providers\CoreServiceProvider;
use App\Modules\Evidence\Providers\EvidenceServiceProvider;
use App\Modules\Identity\Providers\IdentityServiceProvider;
use App\Modules\Intelligence\Providers\IntelligenceServiceProvider;
use App\Modules\Location\Providers\LocationServiceProvider;
use App\Modules\Notifications\Providers\NotificationsServiceProvider;
use App\Modules\Numbers\Providers\NumbersServiceProvider;
use App\Modules\Organizations\Providers\OrganizationsServiceProvider;
use App\Modules\Partners\Providers\PartnersServiceProvider;
use App\Modules\Privacy\Providers\PrivacyServiceProvider;
use App\Modules\Reporting\Providers\ReportingServiceProvider;

return [
    'modules' => [
        'Core' => [
            'provider' => CoreServiceProvider::class,
            'label' => 'Core Platform',
            'phase' => 1,
            'owner' => 'platform',
        ],
        'Identity' => [
            'provider' => IdentityServiceProvider::class,
            'label' => 'Identity & Access',
            'phase' => 2,
            'owner' => 'identity',
        ],
        'Access' => [
            'provider' => AccessServiceProvider::class,
            'label' => 'Roles & Permissions',
            'phase' => 2,
            'owner' => 'identity',
        ],
        'Organizations' => [
            'provider' => OrganizationsServiceProvider::class,
            'label' => 'Organizations',
            'phase' => 2,
            'owner' => 'partnerships',
        ],
        'Numbers' => [
            'provider' => NumbersServiceProvider::class,
            'label' => 'Number Intelligence',
            'phase' => 3,
            'owner' => 'intelligence',
        ],
        'Reporting' => [
            'provider' => ReportingServiceProvider::class,
            'label' => 'Fraud Reporting',
            'phase' => 4,
            'owner' => 'reporting',
        ],
        'Evidence' => [
            'provider' => EvidenceServiceProvider::class,
            'label' => 'Evidence Management',
            'phase' => 4,
            'owner' => 'reporting',
        ],
        'Cases' => [
            'provider' => CasesServiceProvider::class,
            'label' => 'Case Management',
            'phase' => 5,
            'owner' => 'investigations',
        ],
        'Intelligence' => [
            'provider' => IntelligenceServiceProvider::class,
            'label' => 'Pattern Analysis',
            'phase' => 6,
            'owner' => 'intelligence',
        ],
        'Location' => [
            'provider' => LocationServiceProvider::class,
            'label' => 'Location Intelligence',
            'phase' => 7,
            'owner' => 'investigations',
        ],
        'Notifications' => [
            'provider' => NotificationsServiceProvider::class,
            'label' => 'Notifications',
            'phase' => 5,
            'owner' => 'platform',
        ],
        'Partners' => [
            'provider' => PartnersServiceProvider::class,
            'label' => 'Partner Integrations',
            'phase' => 8,
            'owner' => 'partnerships',
        ],
        'Privacy' => [
            'provider' => PrivacyServiceProvider::class,
            'label' => 'Privacy Rights',
            'phase' => 9,
            'owner' => 'platform',
        ],
        'Audit' => [
            'provider' => AuditServiceProvider::class,
            'label' => 'Audit & Security',
            'phase' => 1,
            'owner' => 'platform',
        ],
        'Content' => [
            'provider' => ContentServiceProvider::class,
            'label' => 'Public Content',
            'phase' => 3,
            'owner' => 'public',
        ],
    ],
];
