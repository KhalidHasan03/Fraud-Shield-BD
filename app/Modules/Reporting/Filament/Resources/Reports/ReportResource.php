<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports;

use App\Modules\Reporting\Filament\Resources\Reports\Pages\ListReports;
use App\Modules\Reporting\Filament\Resources\Reports\Pages\ViewReport;
use App\Modules\Reporting\Filament\Resources\Reports\RelationManagers\EvidenceRelationManager;
use App\Modules\Reporting\Filament\Resources\Reports\RelationManagers\MessagesRelationManager;
use App\Modules\Reporting\Filament\Resources\Reports\Schemas\ReportInfolist;
use App\Modules\Reporting\Filament\Resources\Reports\Tables\ReportsTable;
use App\Modules\Reporting\Models\Report;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string $recordTitleAttribute = 'reference';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Reports';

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
        return ReportInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MessagesRelationManager::class,
            EvidenceRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReports::route('/'),
            'view' => ViewReport::route('/{record}'),
        ];
    }
}
