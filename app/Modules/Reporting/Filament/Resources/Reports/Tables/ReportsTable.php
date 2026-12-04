<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\Tables;

use App\Modules\Reporting\Models\Report;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Report::statuses()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('incident_type')
                    ->formatStateUsing(fn (string $state): string => Report::incidentTypes()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('masked_number')
                    ->label('Number')
                    ->state(fn (Report $record): ?string => $record->maskedNumber())
                    ->searchable(query: fn ($query, string $search) => $query->where('normalized_number', 'like', '%'.$search.'%')),
                TextColumn::make('title')
                    ->limit(48)
                    ->wrap(),
                TextColumn::make('contact_email')
                    ->label('Contact')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('submitted_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(Report::statuses()),
                SelectFilter::make('incident_type')
                    ->options(Report::incidentTypes()),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
