<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Districts\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UpazilasRelationManager extends RelationManager
{
    protected static string $relationship = 'upazilas';

    protected static ?string $title = 'Upazilas';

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
            ])
            ->defaultSort('name_en');
    }
}
