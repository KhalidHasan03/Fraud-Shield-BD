<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Policies;

use App\Modules\Identity\Models\User;

class NumberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('numbers.view');
    }

    public function view(User $user): bool
    {
        return $user->can('numbers.view');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user): bool
    {
        return false;
    }

    public function delete(User $user): bool
    {
        return false;
    }

    public function restore(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user): bool
    {
        return false;
    }
}
