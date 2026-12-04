<?php

declare(strict_types=1);

namespace App\Modules\Audit\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;

final class AuditServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Audit';
    }
}
