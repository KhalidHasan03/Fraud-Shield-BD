<?php

declare(strict_types=1);

namespace App\Modules\Identity\Filament\Resources\Users\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Filament\Resources\Users\UserResource;
use App\Modules\Identity\Models\User;
use Filament\Resources\Pages\CreateRecord;
use LogicException;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        $user = $this->userRecord();

        app(AuditLogger::class)->record('user.created', $user, [], [
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->getRoleNames()->all(),
        ]);
    }

    private function userRecord(): User
    {
        $record = $this->getRecord();

        if (! $record instanceof User) {
            throw new LogicException('Expected a user record.');
        }

        return $record;
    }
}
