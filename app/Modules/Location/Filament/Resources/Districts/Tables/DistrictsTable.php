<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Districts\Tables;

use App\Modules\Location\Models\Division;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DistrictsTable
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
                TextColumn::make('division.name_en')
                    ->label('Division')
                    ->sortable(),
                TextColumn::make('code')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('upazilas_count')
                    ->label('Upazilas')
                    ->counts('upazilas')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('division_id')
                    ->label('Division')
                    ->options(fn (): array => Division::query()->orderBy('name_en')->pluck('name_en', 'id')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('name_en')
            ->emptyStateHeading('No districts')
            ->emptyStateDescription('Seed the location reference data to populate districts.');
    }
}
