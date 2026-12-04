<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Districts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DistrictInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('District')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name_en')
                            ->label('Name (English)'),
                        TextEntry::make('name_bn')
                            ->label('Name (Bangla)'),
                        TextEntry::make('division.name_en')
                            ->label('Division'),
                        TextEntry::make('code'),
                        TextEntry::make('slug'),
                    ]),
            ]);
    }
}
