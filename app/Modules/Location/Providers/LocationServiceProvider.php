<?php

declare(strict_types=1);

namespace App\Modules\Location\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use App\Modules\Location\Models\Upazila;
use App\Modules\Location\Policies\DistrictPolicy;
use App\Modules\Location\Policies\DivisionPolicy;
use App\Modules\Location\Policies\UpazilaPolicy;
use Illuminate\Support\Facades\Gate;

final class LocationServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Location';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Division::class, DivisionPolicy::class);
        Gate::policy(District::class, DistrictPolicy::class);
        Gate::policy(Upazila::class, UpazilaPolicy::class);
    }
}
