<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Organizations\Models\Organization;
use App\Modules\Organizations\Policies\OrganizationPolicy;
use Illuminate\Support\Facades\Gate;

final class OrganizationsServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Organizations';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Organization::class, OrganizationPolicy::class);
    }
}
