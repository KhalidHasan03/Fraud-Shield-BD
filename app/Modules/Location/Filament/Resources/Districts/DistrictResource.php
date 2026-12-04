<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Districts;

use App\Modules\Location\Filament\Resources\Districts\Pages\ListDistricts;
use App\Modules\Location\Filament\Resources\Districts\Pages\ViewDistrict;
use App\Modules\Location\Filament\Resources\Districts\RelationManagers\UpazilasRelationManager;
use App\Modules\Location\Filament\Resources\Districts\Schemas\DistrictInfolist;
use App\Modules\Location\Filament\Resources\Districts\Tables\DistrictsTable;
use App\Modules\Location\Models\District;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DistrictResource extends Resource
{
    protected static ?string $model = District::class;

    protected static ?string $recordTitleAttribute = 'name_en';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|\UnitEnum|null $navigationGroup = 'Location';

    protected static ?string $navigationLabel = 'Districts';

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
        return DistrictInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DistrictsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            UpazilasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDistricts::route('/'),
            'view' => ViewDistrict::route('/{record}'),
        ];
    }
}
