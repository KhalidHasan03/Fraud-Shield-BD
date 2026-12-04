<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContentArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('public_id'),
                TextEntry::make('title_bn')->label('Title (Bangla)'),
                TextEntry::make('title_en')->label('Title (English)'),
                TextEntry::make('category.name_en')->label('Category')->placeholder('-'),
                TextEntry::make('status')->badge(),
                TextEntry::make('published_at')->dateTime()->placeholder('-'),
                TextEntry::make('author.name')->label('Author')->placeholder('-'),
                TextEntry::make('summary_bn')->label('Summary (Bangla)')->placeholder('-'),
                TextEntry::make('summary_en')->label('Summary (English)')->placeholder('-'),
                TextEntry::make('body_bn')->label('Body (Bangla)')->columnSpanFull(),
                TextEntry::make('body_en')->label('Body (English)')->columnSpanFull(),
                TextEntry::make('created_at')->dateTime(),
                TextEntry::make('updated_at')->dateTime(),
            ]);
    }
}
