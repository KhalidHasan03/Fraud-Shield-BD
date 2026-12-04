<?php

declare(strict_types=1);

namespace App\Modules\Cases\Providers;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Policies\CasePolicy;
use App\Modules\Core\Providers\ModuleServiceProvider;
use Illuminate\Support\Facades\Gate;

final class CasesServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Cases';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(CaseRecord::class, CasePolicy::class);
    }
}
