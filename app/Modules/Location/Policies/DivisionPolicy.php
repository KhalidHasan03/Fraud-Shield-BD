<?php

declare(strict_types=1);

namespace App\Modules\Location\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Location\Models\Division;

class DivisionPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('locations.view');
    }

    public function view(User $actor, Division $division): bool
    {
        return $actor->can('locations.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('locations.manage');
    }

    public function update(User $actor, Division $division): bool
    {
        return $actor->can('locations.manage');
    }

    public function delete(User $actor, Division $division): bool
    {
        return $actor->can('locations.manage');
    }

    public function restore(User $actor, Division $division): bool
    {
        return false;
    }

    public function forceDelete(User $actor, Division $division): bool
    {
        return false;
    }
}
