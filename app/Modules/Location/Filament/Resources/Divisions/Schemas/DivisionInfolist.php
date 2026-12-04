<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DivisionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Division')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name_en')
                            ->label('Name (English)'),
                        TextEntry::make('name_bn')
                            ->label('Name (Bangla)'),
                        TextEntry::make('code'),
                        TextEntry::make('slug'),
                    ]),
            ]);
    }
}
