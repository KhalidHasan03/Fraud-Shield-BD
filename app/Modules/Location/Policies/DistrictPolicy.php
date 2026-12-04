<?php

declare(strict_types=1);

namespace App\Modules\Location\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Location\Models\District;

class DistrictPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('locations.view');
    }

    public function view(User $actor, District $district): bool
    {
        return $actor->can('locations.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('locations.manage');
    }

    public function update(User $actor, District $district): bool
    {
        return $actor->can('locations.manage');
    }

    public function delete(User $actor, District $district): bool
    {
        return $actor->can('locations.manage');
    }

    public function restore(User $actor, District $district): bool
    {
        return false;
    }

    public function forceDelete(User $actor, District $district): bool
    {
        return false;
    }
}
