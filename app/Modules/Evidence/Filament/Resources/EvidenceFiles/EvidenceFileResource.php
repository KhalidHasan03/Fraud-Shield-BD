<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Filament\Resources\EvidenceFiles;

use App\Modules\Evidence\Filament\Resources\EvidenceFiles\Pages\ListEvidenceFiles;
use App\Modules\Evidence\Filament\Resources\EvidenceFiles\Pages\ViewEvidenceFile;
use App\Modules\Evidence\Filament\Resources\EvidenceFiles\Schemas\EvidenceFileInfolist;
use App\Modules\Evidence\Filament\Resources\EvidenceFiles\Tables\EvidenceFilesTable;
use App\Modules\Evidence\Models\EvidenceFile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class EvidenceFileResource extends Resource
{
    protected static ?string $model = EvidenceFile::class;

    protected static ?string $recordTitleAttribute = 'original_name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperClip;

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Evidence';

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
        return EvidenceFileInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EvidenceFilesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvidenceFiles::route('/'),
            'view' => ViewEvidenceFile::route('/{record}'),
        ];
    }
}
