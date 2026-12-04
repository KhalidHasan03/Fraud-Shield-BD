<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Intelligence\Models\RiskSignal;

class RiskSignalPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('intelligence.view');
    }

    public function view(User $actor, RiskSignal $signal): bool
    {
        return $actor->can('intelligence.view');
    }

    public function create(User $actor): bool
    {
        return false;
    }

    public function update(User $actor, RiskSignal $signal): bool
    {
        return false;
    }

    public function delete(User $actor, RiskSignal $signal): bool
    {
        return false;
    }

    public function review(User $actor, RiskSignal $signal): bool
    {
        return $actor->can('intelligence.review') && $signal->isPending();
    }

    public function restore(User $actor, RiskSignal $signal): bool
    {
        return false;
    }

    public function forceDelete(User $actor, RiskSignal $signal): bool
    {
        return false;
    }
}
