<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases;

use App\Modules\Cases\Filament\Resources\Cases\Pages\CreateCase;
use App\Modules\Cases\Filament\Resources\Cases\Pages\ListCases;
use App\Modules\Cases\Filament\Resources\Cases\Pages\ViewCase;
use App\Modules\Cases\Filament\Resources\Cases\RelationManagers\MembersRelationManager;
use App\Modules\Cases\Filament\Resources\Cases\RelationManagers\NotesRelationManager;
use App\Modules\Cases\Filament\Resources\Cases\RelationManagers\ReportsRelationManager;
use App\Modules\Cases\Filament\Resources\Cases\RelationManagers\TasksRelationManager;
use App\Modules\Cases\Filament\Resources\Cases\RelationManagers\TimelineRelationManager;
use App\Modules\Cases\Filament\Resources\Cases\Schemas\CaseForm;
use App\Modules\Cases\Filament\Resources\Cases\Schemas\CaseInfolist;
use App\Modules\Cases\Filament\Resources\Cases\Tables\CasesTable;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Identity\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CaseResource extends Resource
{
    protected static ?string $model = CaseRecord::class;

    protected static ?string $recordTitleAttribute = 'reference';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Cases';

    public static function canCreate(): bool
    {
        return auth()->user()?->can('cases.create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return CaseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CaseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CasesTable::configure($table);
    }

    /**
     * @return Builder<CaseRecord>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = CaseRecord::query();
        $user = auth()->user();

        if ($user instanceof User) {
            return $query->visibleTo($user);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            ReportsRelationManager::class,
            MembersRelationManager::class,
            NotesRelationManager::class,
            TasksRelationManager::class,
            TimelineRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCases::route('/'),
            'create' => CreateCase::route('/create'),
            'view' => ViewCase::route('/{record}'),
        ];
    }
}
