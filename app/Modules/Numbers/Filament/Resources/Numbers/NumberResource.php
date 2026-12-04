<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers;

use App\Modules\Numbers\Filament\Resources\Numbers\Pages\ListNumbers;
use App\Modules\Numbers\Filament\Resources\Numbers\Pages\ViewNumber;
use App\Modules\Numbers\Filament\Resources\Numbers\RelationManagers\EventsRelationManager;
use App\Modules\Numbers\Filament\Resources\Numbers\Schemas\NumberInfolist;
use App\Modules\Numbers\Filament\Resources\Numbers\Tables\NumbersTable;
use App\Modules\Numbers\Models\NumberProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NumberResource extends Resource
{
    protected static ?string $model = NumberProfile::class;

    protected static ?string $recordTitleAttribute = 'masked';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Numbers';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return NumberInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NumbersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            EventsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNumbers::route('/'),
            'view' => ViewNumber::route('/{record}'),
        ];
    }
}
