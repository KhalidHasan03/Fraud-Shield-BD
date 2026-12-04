<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions;

use App\Modules\Location\Filament\Resources\Divisions\Pages\ListDivisions;
use App\Modules\Location\Filament\Resources\Divisions\Pages\ViewDivision;
use App\Modules\Location\Filament\Resources\Divisions\RelationManagers\DistrictsRelationManager;
use App\Modules\Location\Filament\Resources\Divisions\Schemas\DivisionInfolist;
use App\Modules\Location\Filament\Resources\Divisions\Tables\DivisionsTable;
use App\Modules\Location\Models\Division;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DivisionResource extends Resource
{
    protected static ?string $model = Division::class;

    protected static ?string $recordTitleAttribute = 'name_en';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|\UnitEnum|null $navigationGroup = 'Location';

    protected static ?string $navigationLabel = 'Divisions';

    public static function canAccess(): bool
    {
        return (bool) config('location.enabled', false) && parent::canAccess();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return DivisionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DivisionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            DistrictsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDivisions::route('/'),
            'view' => ViewDivision::route('/{record}'),
        ];
    }
}
