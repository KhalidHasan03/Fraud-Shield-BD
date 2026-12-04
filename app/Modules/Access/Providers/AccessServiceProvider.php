<?php

declare(strict_types=1);

namespace App\Modules\Access\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;

final class AccessServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Access';
    }
}
