<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Filament\Resources\Organizations;

use App\Modules\Organizations\Filament\Resources\Organizations\Pages\CreateOrganization;
use App\Modules\Organizations\Filament\Resources\Organizations\Pages\EditOrganization;
use App\Modules\Organizations\Filament\Resources\Organizations\Pages\ListOrganizations;
use App\Modules\Organizations\Filament\Resources\Organizations\Pages\ViewOrganization;
use App\Modules\Organizations\Filament\Resources\Organizations\RelationManagers\MembersRelationManager;
use App\Modules\Organizations\Filament\Resources\Organizations\Schemas\OrganizationForm;
use App\Modules\Organizations\Filament\Resources\Organizations\Schemas\OrganizationInfolist;
use App\Modules\Organizations\Filament\Resources\Organizations\Tables\OrganizationsTable;
use App\Modules\Organizations\Models\Organization;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    public static function form(Schema $schema): Schema
    {
        return OrganizationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrganizationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizations::route('/'),
            'create' => CreateOrganization::route('/create'),
            'view' => ViewOrganization::route('/{record}'),
            'edit' => EditOrganization::route('/{record}/edit'),
        ];
    }
}
