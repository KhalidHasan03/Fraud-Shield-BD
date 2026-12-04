<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DistrictsRelationManager extends RelationManager
{
    protected static string $relationship = 'districts';

    protected static ?string $title = 'Districts';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (English)')
                    ->searchable(),
                TextColumn::make('name_bn')
                    ->label('Name (Bangla)'),
                TextColumn::make('code')
                    ->copyable(),
                TextColumn::make('upazilas_count')
                    ->label('Upazilas')
                    ->counts('upazilas')
                    ->numeric(),
            ])
            ->defaultSort('name_en');
    }
}
