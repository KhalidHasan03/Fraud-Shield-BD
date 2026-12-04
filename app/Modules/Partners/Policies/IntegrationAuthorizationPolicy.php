<?php

declare(strict_types=1);

namespace App\Modules\Partners\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Partners\Models\IntegrationAuthorization;

class IntegrationAuthorizationPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('partners.view') || $actor->can('settings.integrations.manage');
    }

    public function view(User $actor, IntegrationAuthorization $authorization): bool
    {
        return $actor->can('partners.view') || $actor->can('settings.integrations.manage');
    }

    public function create(User $actor): bool
    {
        return $actor->can('settings.integrations.manage');
    }

    public function update(User $actor, IntegrationAuthorization $authorization): bool
    {
        return $actor->can('settings.integrations.manage');
    }

    public function delete(User $actor, IntegrationAuthorization $authorization): bool
    {
        return false;
    }
}
