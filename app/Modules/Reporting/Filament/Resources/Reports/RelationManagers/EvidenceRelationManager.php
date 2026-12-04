<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\RelationManagers;

use App\Modules\Evidence\Models\EvidenceFile;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EvidenceRelationManager extends RelationManager
{
    protected static string $relationship = 'evidence';

    protected static ?string $title = 'Evidence';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('original_name')
                    ->label('File')
                    ->limit(40)
                    ->wrap(),
                TextColumn::make('mime_type')
                    ->label('Type'),
                TextColumn::make('size_bytes')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 1024, 1).' KB'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('scan_status')
                    ->label('Scan')
                    ->badge(),
                TextColumn::make('sha256')
                    ->label('SHA256')
                    ->limit(16)
                    ->tooltip(fn (EvidenceFile $record): string => $record->sha256)
                    ->copyable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Open')
                    ->url(fn (EvidenceFile $record): string => $record->signedDownloadUrl())
                    ->openUrlInNewTab()
                    ->visible(fn (EvidenceFile $record): bool => (auth()->user()?->can('download', $record) ?? false) && $record->isDownloadable()),
            ]);
    }
}
