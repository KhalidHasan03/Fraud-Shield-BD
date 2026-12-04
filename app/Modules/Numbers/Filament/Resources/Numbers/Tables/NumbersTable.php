<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers\Tables;

use App\Modules\Numbers\Models\NumberProfile;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NumbersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('masked')
                    ->label('Number')
                    ->searchable(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('operator')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('report_count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('verified_report_count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('last_reported_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(NumberProfile::statuses()),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
