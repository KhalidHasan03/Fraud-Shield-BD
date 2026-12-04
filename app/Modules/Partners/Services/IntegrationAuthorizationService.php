<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Partners\Models\IntegrationAuthorization;
use Illuminate\Database\Eloquent\Builder;

final class IntegrationAuthorizationService
{
    public function allows(string $provider, ?int $organizationId = null): bool
    {
        if (! (bool) config('partners.real_integrations_enabled', false)) {
            return false;
        }

        if ((bool) config('partners.mock_only', true)) {
            return false;
        }

        return IntegrationAuthorization::query()
            ->where('provider', $provider)
            ->where('status', IntegrationAuthorization::STATUS_AUTHORIZED)
            ->where(function (Builder $query) use ($organizationId): void {
                $query->whereNull('organization_id');

                if ($organizationId !== null) {
                    $query->orWhere('organization_id', $organizationId);
                }
            })
            ->exists();
    }
}
