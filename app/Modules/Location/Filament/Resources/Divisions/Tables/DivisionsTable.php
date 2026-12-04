<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DivisionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (English)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_bn')
                    ->label('Name (Bangla)')
                    ->searchable(),
                TextColumn::make('code')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('districts_count')
                    ->label('Districts')
                    ->counts('districts')
                    ->numeric()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('name_en')
            ->emptyStateHeading('No divisions')
            ->emptyStateDescription('Seed the location reference data to populate divisions.');
    }
}
