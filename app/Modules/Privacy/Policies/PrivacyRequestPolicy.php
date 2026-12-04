<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Models\PrivacyRequest;
use Filament\Facades\Filament;

final class PrivacyRequestPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->onAdminPanel()
            && $actor->hasAnyRole(['super_admin', 'administrator', 'auditor']);
    }

    public function view(User $actor, PrivacyRequest $request): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return false;
    }

    public function update(User $actor, PrivacyRequest $request): bool
    {
        return $this->onAdminPanel()
            && $actor->hasAnyRole(['super_admin', 'administrator']);
    }

    public function delete(User $actor, PrivacyRequest $request): bool
    {
        return false;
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
