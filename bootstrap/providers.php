<?php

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
use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\StaffPanelProvider;

return [
    AccessServiceProvider::class,
    AuditServiceProvider::class,
    CasesServiceProvider::class,
    ContentServiceProvider::class,
    CoreServiceProvider::class,
    EvidenceServiceProvider::class,
    IdentityServiceProvider::class,
    IntelligenceServiceProvider::class,
    LocationServiceProvider::class,
    NotificationsServiceProvider::class,
    NumbersServiceProvider::class,
    OrganizationsServiceProvider::class,
    PartnersServiceProvider::class,
    PrivacyServiceProvider::class,
    ReportingServiceProvider::class,
    AppServiceProvider::class,
    AdminPanelProvider::class,
    StaffPanelProvider::class,
];
