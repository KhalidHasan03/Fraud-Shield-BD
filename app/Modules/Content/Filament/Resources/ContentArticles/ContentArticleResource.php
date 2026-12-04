<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles;

use App\Modules\Content\Filament\Resources\ContentArticles\Pages\CreateContentArticle;
use App\Modules\Content\Filament\Resources\ContentArticles\Pages\EditContentArticle;
use App\Modules\Content\Filament\Resources\ContentArticles\Pages\ListContentArticles;
use App\Modules\Content\Filament\Resources\ContentArticles\Pages\ViewContentArticle;
use App\Modules\Content\Filament\Resources\ContentArticles\Schemas\ContentArticleForm;
use App\Modules\Content\Filament\Resources\ContentArticles\Schemas\ContentArticleInfolist;
use App\Modules\Content\Filament\Resources\ContentArticles\Tables\ContentArticlesTable;
use App\Modules\Content\Models\ContentArticle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContentArticleResource extends Resource
{
    protected static ?string $model = ContentArticle::class;

    protected static ?string $recordTitleAttribute = 'title_en';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Articles';

    public static function form(Schema $schema): Schema
    {
        return ContentArticleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContentArticleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContentArticlesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContentArticles::route('/'),
            'create' => CreateContentArticle::route('/create'),
            'view' => ViewContentArticle::route('/{record}'),
            'edit' => EditContentArticle::route('/{record}/edit'),
        ];
    }
}
