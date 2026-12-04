<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests\Pages;

use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\PrivacyRequestResource;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Privacy\Services\PrivacyRequestService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Throwable;

class ViewPrivacyRequest extends ViewRecord
{
    protected static string $resource = PrivacyRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn (PrivacyRequest $record): bool => auth()->user()?->can('update', $record) ?? false),
            Action::make('markInReview')
                ->label('Mark in review')
                ->color('warning')
                ->visible(fn (PrivacyRequest $record): bool => $record->status === PrivacyRequest::STATUS_PENDING
                    && (auth()->user()?->can('update', $record) ?? false))
                ->action(function (PrivacyRequest $record): void {
                    $record->forceFill(['status' => PrivacyRequest::STATUS_IN_REVIEW])->save();
                    $this->record->refresh();
                    Notification::make()->title('Privacy request marked in review')->success()->send();
                }),
            Action::make('complete')
                ->label('Complete request')
                ->color('success')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('response_notes')
                        ->label('Response notes')
                        ->rows(4)
                        ->maxLength(5000),
                ])
                ->visible(fn (PrivacyRequest $record): bool => $record->isOpen()
                    && (auth()->user()?->can('update', $record) ?? false))
                ->action(function (PrivacyRequest $record, array $data, PrivacyRequestService $service): void {
                    $actor = auth()->user();

                    if (! $actor instanceof User) {
                        return;
                    }

                    try {
                        $service->complete($record, $actor, $data['response_notes'] ?? null);
                        $this->record->refresh();
                        Notification::make()->title('Privacy request completed')->success()->send();
                    } catch (Throwable $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('reject')
                ->label('Reject request')
                ->color('danger')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('response_notes')
                        ->label('Reason / notes')
                        ->required()
                        ->rows(4)
                        ->maxLength(5000),
                ])
                ->visible(fn (PrivacyRequest $record): bool => $record->isOpen()
                    && (auth()->user()?->can('update', $record) ?? false))
                ->action(function (PrivacyRequest $record, array $data, PrivacyRequestService $service): void {
                    $actor = auth()->user();

                    if (! $actor instanceof User) {
                        return;
                    }

                    try {
                        $service->reject($record, $actor, $data['response_notes'] ?? null);
                        $this->record->refresh();
                        Notification::make()->title('Privacy request rejected')->success()->send();
                    } catch (Throwable $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
