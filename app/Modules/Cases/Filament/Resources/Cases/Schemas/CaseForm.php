<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Schemas;

use App\Modules\Cases\Models\CaseRecord;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Case')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        Textarea::make('summary')
                            ->rows(4)
                            ->columnSpanFull(),
                        Select::make('priority')
                            ->options(CaseRecord::priorities())
                            ->required()
                            ->default(CaseRecord::PRIORITY_NORMAL),
                        Select::make('lead_investigator_id')
                            ->relationship('leadInvestigator', 'name')
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }
}
