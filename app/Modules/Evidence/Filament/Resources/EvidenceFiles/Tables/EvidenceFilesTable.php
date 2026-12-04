<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Filament\Resources\EvidenceFiles\Tables;

use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Reporting\Filament\Resources\Reports\ReportResource;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EvidenceFilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('original_name')
                    ->label('File')
                    ->limit(40)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('report.reference')
                    ->label('Report')
                    ->url(fn (EvidenceFile $record): string => ReportResource::getUrl('view', ['record' => $record->report]))
                    ->searchable(),
                TextColumn::make('mime_type')
                    ->label('Type'),
                TextColumn::make('size_bytes')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 1024, 1).' KB')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('scan_status')
                    ->label('Scan')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        EvidenceFile::STATUS_ACTIVE => 'Active',
                        EvidenceFile::STATUS_QUARANTINED => 'Quarantined',
                    ]),
                SelectFilter::make('scan_status')
                    ->options([
                        EvidenceFile::SCAN_CLEAN => 'Clean',
                        EvidenceFile::SCAN_PENDING => 'Pending',
                        'quarantined' => 'Quarantined',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
