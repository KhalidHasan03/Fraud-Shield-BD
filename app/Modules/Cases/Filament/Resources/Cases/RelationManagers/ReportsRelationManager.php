<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'reports';

    protected static ?string $title = 'Linked reports';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('incident_type')
                    ->label('Type'),
                TextColumn::make('title')
                    ->limit(50),
                TextColumn::make('pivot.linked_at')
                    ->label('Linked')
                    ->dateTime(),
                TextColumn::make('pivot.reason')
                    ->label('Reason')
                    ->placeholder('-')
                    ->toggleable(),
            ]);
    }
}
