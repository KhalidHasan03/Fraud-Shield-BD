<?php

declare(strict_types=1);

namespace App\Modules\Location\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Location\Models\Upazila;

class UpazilaPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('locations.view');
    }

    public function view(User $actor, Upazila $upazila): bool
    {
        return $actor->can('locations.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('locations.manage');
    }

    public function update(User $actor, Upazila $upazila): bool
    {
        return $actor->can('locations.manage');
    }

    public function delete(User $actor, Upazila $upazila): bool
    {
        return $actor->can('locations.manage');
    }

    public function restore(User $actor, Upazila $upazila): bool
    {
        return false;
    }

    public function forceDelete(User $actor, Upazila $upazila): bool
    {
        return false;
    }
}
