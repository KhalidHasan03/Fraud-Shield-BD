<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Filament\Resources\EvidenceFiles\Pages;

use App\Modules\Evidence\Filament\Resources\EvidenceFiles\EvidenceFileResource;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Evidence\Services\EvidenceService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewEvidenceFile extends ViewRecord
{
    protected static string $resource = EvidenceFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download')
                ->label('Open file')
                ->url(fn (EvidenceFile $record): string => $record->signedDownloadUrl())
                ->openUrlInNewTab()
                ->visible(fn (EvidenceFile $record): bool => (auth()->user()?->can('download', $record) ?? false) && $record->isDownloadable()),
            Action::make('quarantine')
                ->label('Quarantine')
                ->color('danger')
                ->schema([
                    Textarea::make('reason')
                        ->required()
                        ->rows(4),
                ])
                ->visible(fn (EvidenceFile $record): bool => (auth()->user()?->can('quarantine', $record) ?? false)
                    && $record->status === EvidenceFile::STATUS_ACTIVE)
                ->action(function (EvidenceFile $record, array $data, EvidenceService $service): void {
                    $actor = auth()->user();

                    if ($actor === null) {
                        return;
                    }

                    $service->quarantine($record, $actor, $data['reason']);
                    $record->refresh();
                    Notification::make()->title('Evidence quarantined')->success()->send();
                }),
        ];
    }
}
