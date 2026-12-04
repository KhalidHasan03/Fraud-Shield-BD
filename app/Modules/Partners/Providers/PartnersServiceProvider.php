<?php

declare(strict_types=1);

namespace App\Modules\Partners\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Partners\Contracts\WebhookTransport;
use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Mocks\MockBankAdapter;
use App\Modules\Partners\Mocks\MockLawEnforcementAdapter;
use App\Modules\Partners\Mocks\MockMfsAdapter;
use App\Modules\Partners\Mocks\MockTelecomAdapter;
use App\Modules\Partners\Mocks\MockWebhookTransport;
use App\Modules\Partners\Models\IntegrationAuthorization;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Models\PartnerRequest;
use App\Modules\Partners\Models\WebhookDelivery;
use App\Modules\Partners\Policies\IntegrationAuthorizationPolicy;
use App\Modules\Partners\Policies\PartnerClientPolicy;
use App\Modules\Partners\Policies\PartnerRequestPolicy;
use App\Modules\Partners\Policies\WebhookDeliveryPolicy;
use App\Modules\Partners\Services\PartnerAdapterRegistry;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;

final class PartnersServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Partners';
    }

    public function register(): void
    {
        parent::register();

        $this->app->singleton(WebhookTransport::class, MockWebhookTransport::class);

        $this->app->singleton(PartnerAdapterRegistry::class, static fn (): PartnerAdapterRegistry => new PartnerAdapterRegistry([
            IntegrationAuthorization::PROVIDER_MFS => new MockMfsAdapter,
            IntegrationAuthorization::PROVIDER_TELECOM => new MockTelecomAdapter,
            IntegrationAuthorization::PROVIDER_BANK => new MockBankAdapter,
            IntegrationAuthorization::PROVIDER_LAW_ENFORCEMENT => new MockLawEnforcementAdapter,
        ]));
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(PartnerClient::class, PartnerClientPolicy::class);
        Gate::policy(PartnerRequest::class, PartnerRequestPolicy::class);
        Gate::policy(WebhookDelivery::class, WebhookDeliveryPolicy::class);
        Gate::policy(IntegrationAuthorization::class, IntegrationAuthorizationPolicy::class);

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('partner-reads', function (Request $request): Limit {
            return Limit::perMinute(max(1, (int) config('partners.rate_limits.reads', 120)))
                ->by($this->rateLimitKey($request))
                ->response(static fn (Request $request, array $headers) => PartnerResponse::error(
                    'rate_limited',
                    'Too many requests.',
                    429,
                )->withHeaders($headers));
        });

        RateLimiter::for('partner-writes', function (Request $request): Limit {
            $client = $request->user();
            $perMinute = $client instanceof PartnerClient
                ? $client->rate_limit_per_minute
                : (int) config('partners.rate_limits.writes', 30);

            return Limit::perMinute(max(1, $perMinute))
                ->by($this->rateLimitKey($request))
                ->response(static fn (Request $request, array $headers) => PartnerResponse::error(
                    'rate_limited',
                    'Too many requests.',
                    429,
                )->withHeaders($headers));
        });
    }

    private function rateLimitKey(Request $request): string
    {
        $client = $request->user();

        return $client instanceof PartnerClient
            ? 'partner:'.$client->getKey()
            : 'ip:'.(string) $request->ip();
    }
}
