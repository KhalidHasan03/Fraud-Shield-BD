<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContentCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name_bn')
                    ->label('Name (Bangla)')
                    ->searchable(),
                TextColumn::make('name_en')
                    ->label('Name (English)')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('articles_count')
                    ->counts('articles')
                    ->label('Articles')
                    ->numeric(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
