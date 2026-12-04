<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContentCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(180),
                TextInput::make('name_bn')
                    ->label('Name (Bangla)')
                    ->required()
                    ->maxLength(255),
                TextInput::make('name_en')
                    ->label('Name (English)')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description_bn')
                    ->label('Description (Bangla)')
                    ->rows(3),
                Textarea::make('description_en')
                    ->label('Description (English)')
                    ->rows(3),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
