<?php

declare(strict_types=1);

namespace App\Modules\Identity\Filament\Resources\Users\Schemas;

use App\Modules\Identity\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->password()
                    ->autocomplete('new-password')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(255),
                Select::make('locale')
                    ->options(config('localization.locales'))
                    ->required()
                    ->default('bn'),
                Select::make('timezone')
                    ->options([
                        'Asia/Dhaka' => 'Asia/Dhaka',
                        'Asia/Kolkata' => 'Asia/Kolkata',
                        'Asia/Dubai' => 'Asia/Dubai',
                        'Asia/Singapore' => 'Asia/Singapore',
                        'UTC' => 'UTC',
                    ])
                    ->required()
                    ->default('Asia/Dhaka')
                    ->searchable(),
                Select::make('status')
                    ->options([
                        User::STATUS_ACTIVE => 'Active',
                        User::STATUS_SUSPENDED => 'Suspended',
                        User::STATUS_DEACTIVATED => 'Deactivated',
                    ])
                    ->required()
                    ->default(User::STATUS_ACTIVE),
                DateTimePicker::make('email_verified_at')
                    ->label('Email verified at'),
                Toggle::make('legal_hold')
                    ->label('Legal hold')
                    ->helperText('Blocks anonymization and deletion until cleared by an administrator.'),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->helperText('Staff roles are assigned only by administrators.'),
            ]);
    }
}
