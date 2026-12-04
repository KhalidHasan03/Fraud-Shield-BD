<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\Pages;

use App\Modules\Reporting\Filament\Resources\Reports\ReportResource;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Services\ReportModerationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewReport extends ViewRecord
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('triage')
                ->label('Start review')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('note')
                        ->label('Internal note')
                        ->rows(3),
                ])
                ->visible(fn (Report $record): bool => auth()->user()?->can('triage', $record) ?? false)
                ->action(function (Report $record, array $data, ReportModerationService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $service->triage($record, $actor, $data['note'] ?? null);
                    $record->refresh();
                    Notification::make()->title('Report moved to review')->success()->send();
                }),
            Action::make('requestInfo')
                ->label('Request information')
                ->color('warning')
                ->schema([
                    Textarea::make('body')
                        ->label('Message to reporter')
                        ->required()
                        ->rows(4),
                ])
                ->visible(fn (Report $record): bool => auth()->user()?->can('requestInfo', $record) ?? false)
                ->action(function (Report $record, array $data, ReportModerationService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $service->requestInfo($record, $actor, $data['body']);
                    $record->refresh();
                    Notification::make()->title('Information request sent')->success()->send();
                }),
            Action::make('verify')
                ->label('Verify report')
                ->color('success')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('note')
                        ->label('Internal note')
                        ->rows(3),
                ])
                ->visible(fn (Report $record): bool => auth()->user()?->can('verify', $record) ?? false)
                ->action(function (Report $record, array $data, ReportModerationService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $service->verify($record, $actor, $data['note'] ?? null);
                    $record->refresh();
                    Notification::make()->title('Report verified')->success()->send();
                }),
            Action::make('reject')
                ->label('Reject report')
                ->color('danger')
                ->schema([
                    Textarea::make('reason')
                        ->label('Internal reason')
                        ->required()
                        ->rows(4),
                ])
                ->visible(fn (Report $record): bool => auth()->user()?->can('reject', $record) ?? false)
                ->action(function (Report $record, array $data, ReportModerationService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $service->reject($record, $actor, $data['reason']);
                    $record->refresh();
                    Notification::make()->title('Report rejected')->success()->send();
                }),
            Action::make('markDuplicate')
                ->label('Mark duplicate')
                ->color('gray')
                ->schema([
                    TextInput::make('reference')
                        ->label('Original report reference')
                        ->required()
                        ->maxLength(40),
                ])
                ->visible(fn (Report $record): bool => auth()->user()?->can('markDuplicate', $record) ?? false)
                ->action(function (Report $record, array $data, ReportModerationService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $original = Report::query()
                        ->where('reference', $data['reference'])
                        ->whereKeyNot($record->getKey())
                        ->first();

                    if ($original === null) {
                        Notification::make()->title('Original report not found')->danger()->send();

                        return;
                    }

                    $service->markDuplicate($record, $original, $actor);
                    $record->refresh();
                    Notification::make()->title('Report marked as duplicate')->success()->send();
                }),
        ];
    }
}
