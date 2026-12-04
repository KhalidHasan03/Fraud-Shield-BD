<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Filament\Resources\RiskSignals;

use App\Modules\Intelligence\Filament\Resources\RiskSignals\Pages\ListRiskSignals;
use App\Modules\Intelligence\Filament\Resources\RiskSignals\Pages\ViewRiskSignal;
use App\Modules\Intelligence\Filament\Resources\RiskSignals\Schemas\RiskSignalInfolist;
use App\Modules\Intelligence\Filament\Resources\RiskSignals\Tables\RiskSignalsTable;
use App\Modules\Intelligence\Models\RiskSignal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class RiskSignalResource extends Resource
{
    protected static ?string $model = RiskSignal::class;

    protected static ?string $recordTitleAttribute = 'public_id';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static string|\UnitEnum|null $navigationGroup = 'Intelligence';

    protected static ?string $navigationLabel = 'Risk signals';

    public static function canAccess(): bool
    {
        return (bool) config('intelligence.enabled', false) && parent::canAccess();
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
        return RiskSignalInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RiskSignalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRiskSignals::route('/'),
            'view' => ViewRiskSignal::route('/{record}'),
        ];
    }
}
