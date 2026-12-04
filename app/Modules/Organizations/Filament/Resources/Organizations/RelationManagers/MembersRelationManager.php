<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Filament\Resources\Organizations\RelationManagers;

use App\Modules\Organizations\Models\OrganizationMember;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $title = 'Members';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('role')
                    ->options(OrganizationMember::roles())
                    ->required()
                    ->default(OrganizationMember::ROLE_MEMBER),
                Select::make('status')
                    ->options([
                        OrganizationMember::STATUS_INVITED => 'Invited',
                        OrganizationMember::STATUS_ACTIVE => 'Active',
                        OrganizationMember::STATUS_REVOKED => 'Revoked',
                    ])
                    ->required()
                    ->default(OrganizationMember::STATUS_INVITED),
                DateTimePicker::make('joined_at'),
                Hidden::make('invited_by')
                    ->default(fn () => auth()->id()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Member')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('joined_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
