<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $title = 'Timeline';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('event_type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('from_status')
                    ->placeholder('-'),
                TextColumn::make('to_status')
                    ->placeholder('-'),
                TextColumn::make('actor.name')
                    ->label('Actor')
                    ->placeholder('System'),
                TextColumn::make('summary')
                    ->wrap()
                    ->placeholder('-'),
            ]);
    }
}
