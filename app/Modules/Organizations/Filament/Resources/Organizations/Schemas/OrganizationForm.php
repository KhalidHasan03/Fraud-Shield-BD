<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Filament\Resources\Organizations\Schemas;

use App\Modules\Organizations\Models\Organization;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrganizationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(180),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(180),
                Select::make('type')
                    ->options(Organization::types())
                    ->required(),
                Select::make('status')
                    ->options(Organization::statuses())
                    ->required()
                    ->default(Organization::STATUS_PENDING),
                TextInput::make('registration_number')
                    ->maxLength(120),
                TextInput::make('website')
                    ->url()
                    ->maxLength(255),
                TextInput::make('contact_email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('contact_phone')
                    ->tel()
                    ->maxLength(32),
                TextInput::make('agreement_reference')
                    ->maxLength(120),
                DateTimePicker::make('verified_at'),
            ]);
    }
}
