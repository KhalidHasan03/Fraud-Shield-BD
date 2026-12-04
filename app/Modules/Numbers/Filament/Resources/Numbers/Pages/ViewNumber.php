<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers\Pages;

use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Numbers\Filament\Resources\Numbers\NumberResource;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Services\NumberStatusService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use InvalidArgumentException;

class ViewNumber extends ViewRecord
{
    protected static string $resource = NumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changeStatus')
                ->label('Change status')
                ->schema([
                    Select::make('status')
                        ->options(NumberProfile::statuses())
                        ->required(),
                    Textarea::make('reason')
                        ->required()
                        ->rows(4),
                ])
                ->visible(fn (): bool => auth()->user()?->can('numbers.status.change') ?? false)
                ->action(function (NumberProfile $record, array $data, NumberStatusService $statusService): void {
                    $actor = auth()->user();

                    if (! $actor instanceof User) {
                        return;
                    }

                    try {
                        $number = $statusService->change($record, $data['status'], $actor, $data['reason']);
                        app(NotificationService::class)->numberStatusChanged($number, $number->status);
                        $record->refresh();
                        Notification::make()->title('Number status updated')->success()->send();
                    } catch (InvalidArgumentException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
