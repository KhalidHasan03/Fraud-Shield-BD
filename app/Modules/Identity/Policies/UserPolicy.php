<?php

declare(strict_types=1);

namespace App\Modules\Identity\Policies;

use App\Modules\Identity\Models\User;
use Filament\Facades\Filament;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->onAdminPanel()
            && $actor->hasAnyRole(['super_admin', 'administrator', 'partner_manager', 'auditor']);
    }

    public function view(User $actor, User $target): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return $this->onAdminPanel()
            && $actor->hasAnyRole(['super_admin', 'administrator']);
    }

    public function update(User $actor, User $target): bool
    {
        if (! $this->onAdminPanel() || ! $actor->hasAnyRole(['super_admin', 'administrator'])) {
            return false;
        }

        return ! $target->hasRole('super_admin') || $actor->hasRole('super_admin');
    }

    public function delete(User $actor, User $target): bool
    {
        return $this->onAdminPanel()
            && $actor->hasRole('super_admin')
            && $actor->getKey() !== $target->getKey();
    }

    public function deleteAny(User $actor): bool
    {
        return false;
    }

    private function onAdminPanel(): bool
    {
        $panel = Filament::getCurrentPanel();

        return $panel === null || $panel->getId() === 'admin';
    }
}
