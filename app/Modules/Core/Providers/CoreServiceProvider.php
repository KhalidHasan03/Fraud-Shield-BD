<?php

declare(strict_types=1);

namespace App\Modules\Core\Providers;

final class CoreServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Core';
    }
}
