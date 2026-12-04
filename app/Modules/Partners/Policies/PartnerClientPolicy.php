<?php

declare(strict_types=1);

namespace App\Modules\Partners\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Partners\Models\PartnerClient;

class PartnerClientPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('partners.view');
    }

    public function view(User $actor, PartnerClient $client): bool
    {
        return $actor->can('partners.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('partners.clients.manage');
    }

    public function update(User $actor, PartnerClient $client): bool
    {
        return $actor->can('partners.clients.manage');
    }

    public function delete(User $actor, PartnerClient $client): bool
    {
        return false;
    }

    public function issueToken(User $actor, PartnerClient $client): bool
    {
        return $actor->can('partners.tokens.manage');
    }

    public function rotateToken(User $actor, PartnerClient $client): bool
    {
        return $actor->can('partners.tokens.manage');
    }

    public function revokeToken(User $actor, PartnerClient $client): bool
    {
        return $actor->can('partners.tokens.manage');
    }
}
