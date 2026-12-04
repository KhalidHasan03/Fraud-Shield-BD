<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Filament\Resources\RiskSignals\Pages;

use App\Modules\Intelligence\Filament\Resources\RiskSignals\RiskSignalResource;
use App\Modules\Intelligence\Models\RiskSignal;
use App\Modules\Intelligence\Services\RiskSignalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use InvalidArgumentException;

class ViewRiskSignal extends ViewRecord
{
    protected static string $resource = RiskSignalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('confirm')
                ->label('Confirm signal')
                ->color('success')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('reason')
                        ->label('Review reason')
                        ->required()
                        ->rows(4),
                ])
                ->authorize('review')
                ->visible(fn (RiskSignal $record): bool => auth()->user()?->can('review', $record) ?? false)
                ->action(function (RiskSignal $record, array $data, RiskSignalService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    try {
                        $service->review($record, $actor, RiskSignal::STATUS_CONFIRMED, $data['reason']);
                        $record->refresh();
                        Notification::make()->title('Risk signal confirmed')->success()->send();
                    } catch (InvalidArgumentException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('dismiss')
                ->label('Dismiss signal')
                ->color('danger')
                ->requiresConfirmation()
                ->schema([
                    Textarea::make('reason')
                        ->label('Review reason')
                        ->required()
                        ->rows(4),
                ])
                ->authorize('review')
                ->visible(fn (RiskSignal $record): bool => auth()->user()?->can('review', $record) ?? false)
                ->action(function (RiskSignal $record, array $data, RiskSignalService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    try {
                        $service->review($record, $actor, RiskSignal::STATUS_DISMISSED, $data['reason']);
                        $record->refresh();
                        Notification::make()->title('Risk signal dismissed')->success()->send();
                    } catch (InvalidArgumentException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
