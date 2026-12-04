<?php

declare(strict_types=1);

namespace App\Modules\Identity\Filament\Resources\Users\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Filament\Resources\Users\UserResource;
use App\Modules\Identity\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use LogicException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * @var array<string, mixed>
     */
    private array $before = [];

    protected function beforeSave(): void
    {
        $user = $this->userRecord();

        $this->before = [
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->getRoleNames()->all(),
        ];
    }

    protected function afterSave(): void
    {
        $user = $this->userRecord()->refresh();

        app(AuditLogger::class)->record('user.updated', $user, $this->before, [
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->getRoleNames()->all(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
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
