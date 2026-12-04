<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Organizations\Models\Organization;
use Filament\Facades\Filament;

class OrganizationPolicy
{
    /**
     * @var list<string>
     */
    private array $viewRoles = ['super_admin', 'administrator', 'partner_manager', 'auditor'];

    /**
     * @var list<string>
     */
    private array $manageRoles = ['super_admin', 'administrator', 'partner_manager'];

    public function viewAny(User $actor): bool
    {
        return $this->onAdminPanel() && $actor->hasAnyRole($this->viewRoles);
    }

    public function view(User $actor, Organization $organization): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return $this->onAdminPanel() && $actor->hasAnyRole($this->manageRoles);
    }

    public function update(User $actor, Organization $organization): bool
    {
        return $this->onAdminPanel() && $actor->hasAnyRole($this->manageRoles);
    }

    public function delete(User $actor, Organization $organization): bool
    {
        return $this->onAdminPanel() && $actor->hasAnyRole(['super_admin', 'administrator']);
    }

    public function deleteAny(User $actor): bool
    {
        return $this->onAdminPanel() && $actor->hasAnyRole(['super_admin', 'administrator']);
    }

    private function onAdminPanel(): bool
    {
        $panel = Filament::getCurrentPanel();

        return $panel === null || $panel->getId() === 'admin';
    }
}
