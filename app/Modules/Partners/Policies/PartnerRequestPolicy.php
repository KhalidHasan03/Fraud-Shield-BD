<?php

declare(strict_types=1);

namespace App\Modules\Partners\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Partners\Models\PartnerRequest;

class PartnerRequestPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('partners.requests.view');
    }

    public function view(User $actor, PartnerRequest $request): bool
    {
        return $actor->can('partners.requests.view');
    }

    public function create(User $actor): bool
    {
        return false;
    }

    public function update(User $actor, PartnerRequest $request): bool
    {
        return false;
    }

    public function delete(User $actor, PartnerRequest $request): bool
    {
        return false;
    }
}
