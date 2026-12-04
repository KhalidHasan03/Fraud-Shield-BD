<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use App\Modules\Reporting\Policies\ReportMessagePolicy;
use App\Modules\Reporting\Policies\ReportPolicy;
use Illuminate\Support\Facades\Gate;

final class ReportingServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Reporting';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(ReportMessage::class, ReportMessagePolicy::class);
    }
}
