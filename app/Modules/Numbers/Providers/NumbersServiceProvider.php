<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Policies\NumberPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;

final class NumbersServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Numbers';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(NumberProfile::class, NumberPolicy::class);

        RateLimiter::for('number-lookup', static fn (Request $request): Limit => Limit::perMinute(20)->by($request->ip()));
    }
}
