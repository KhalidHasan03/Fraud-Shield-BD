<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles\Schemas;

use App\Modules\Content\Models\ContentArticle;
use App\Modules\Content\Models\ContentCategory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContentArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(180),
                Select::make('category_id')
                    ->label('Category')
                    ->options(ContentCategory::query()->orderBy('sort_order')->pluck('name_en', 'id'))
                    ->searchable(),
                Select::make('status')
                    ->options(ContentArticle::statuses())
                    ->required()
                    ->default(ContentArticle::STATUS_DRAFT),
                DateTimePicker::make('published_at'),
                TextInput::make('title_bn')
                    ->label('Title (Bangla)')
                    ->required()
                    ->maxLength(255),
                TextInput::make('title_en')
                    ->label('Title (English)')
                    ->required()
                    ->maxLength(255),
                Textarea::make('summary_bn')
                    ->label('Summary (Bangla)')
                    ->rows(3),
                Textarea::make('summary_en')
                    ->label('Summary (English)')
                    ->rows(3),
                Textarea::make('body_bn')
                    ->label('Body (Bangla)')
                    ->required()
                    ->rows(12),
                Textarea::make('body_en')
                    ->label('Body (English)')
                    ->required()
                    ->rows(12),
                Hidden::make('author_id')
                    ->default(fn (): ?int => auth()->id()),
            ]);
    }
}
