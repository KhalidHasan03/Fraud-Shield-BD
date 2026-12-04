<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Intelligence\Models\RiskSignal;
use App\Modules\Intelligence\Policies\RiskSignalPolicy;
use Illuminate\Support\Facades\Gate;

final class IntelligenceServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Intelligence';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(RiskSignal::class, RiskSignalPolicy::class);
    }
}
