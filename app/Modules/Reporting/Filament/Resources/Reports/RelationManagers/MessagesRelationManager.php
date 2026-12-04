<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    protected static ?string $title = 'Messages and notes';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sender_type')
                    ->badge(),
                TextColumn::make('direction')
                    ->badge(),
                TextColumn::make('visibility')
                    ->badge(),
                TextColumn::make('body')
                    ->wrap()
                    ->limit(200),
            ])
            ->filters([
                SelectFilter::make('visibility')
                    ->options([
                        'public' => 'Public',
                        'internal' => 'Internal',
                    ]),
            ]);
    }
}
