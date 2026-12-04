<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories;

use App\Modules\Content\Filament\Resources\ContentCategories\Pages\CreateContentCategory;
use App\Modules\Content\Filament\Resources\ContentCategories\Pages\EditContentCategory;
use App\Modules\Content\Filament\Resources\ContentCategories\Pages\ListContentCategories;
use App\Modules\Content\Filament\Resources\ContentCategories\Schemas\ContentCategoryForm;
use App\Modules\Content\Filament\Resources\ContentCategories\Tables\ContentCategoriesTable;
use App\Modules\Content\Models\ContentCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContentCategoryResource extends Resource
{
    protected static ?string $model = ContentCategory::class;

    protected static ?string $recordTitleAttribute = 'name_en';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Categories';

    public static function form(Schema $schema): Schema
    {
        return ContentCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContentCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContentCategories::route('/'),
            'create' => CreateContentCategory::route('/create'),
            'edit' => EditContentCategory::route('/{record}/edit'),
        ];
    }
}
