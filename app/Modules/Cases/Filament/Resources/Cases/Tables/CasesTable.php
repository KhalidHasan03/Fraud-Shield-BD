<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Tables;

use App\Modules\Cases\Models\CaseRecord;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('opened_at', 'desc')
            ->columns([
                TextColumn::make('reference')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('title')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CaseRecord::statuses()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('priority')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CaseRecord::priorities()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('leadInvestigator.name')
                    ->label('Lead')
                    ->placeholder('Unassigned')
                    ->searchable(),
                TextColumn::make('reports_count')
                    ->label('Reports')
                    ->counts('reports')
                    ->numeric(),
                TextColumn::make('opened_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('closed_at')
                    ->dateTime()
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(CaseRecord::statuses()),
                SelectFilter::make('priority')
                    ->options(CaseRecord::priorities()),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
