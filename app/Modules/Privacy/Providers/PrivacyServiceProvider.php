<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Privacy\Policies\PrivacyRequestPolicy;
use Illuminate\Support\Facades\Gate;

final class PrivacyServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Privacy';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(PrivacyRequest::class, PrivacyRequestPolicy::class);
    }
}
