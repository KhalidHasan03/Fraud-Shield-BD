<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerClients;

use App\Modules\Partners\Filament\Resources\PartnerClients\Pages\CreatePartnerClient;
use App\Modules\Partners\Filament\Resources\PartnerClients\Pages\EditPartnerClient;
use App\Modules\Partners\Filament\Resources\PartnerClients\Pages\ListPartnerClients;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Services\PartnerTokenService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnerClientResource extends Resource
{
    protected static ?string $model = PartnerClient::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static string|\UnitEnum|null $navigationGroup = 'Partners';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(180),
                Select::make('organization_id')
                    ->relationship('organization', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('scopes')
                    ->options(config('partners.scopes'))
                    ->multiple()
                    ->required(),
                TagsInput::make('ip_allowlist')
                    ->placeholder('203.0.113.10'),
                TextInput::make('webhook_url')
                    ->url()
                    ->maxLength(500),
                TextInput::make('rate_limit_per_minute')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(10000)
                    ->default(30)
                    ->required(),
                Select::make('status')
                    ->options(PartnerClient::statuses())
                    ->required()
                    ->default(PartnerClient::STATUS_ACTIVE),
                DateTimePicker::make('expires_at'),
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('organization.name')
                    ->label('Organization')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === PartnerClient::STATUS_ACTIVE ? 'success' : 'danger'),
                TextColumn::make('scopes')
                    ->formatStateUsing(static fn ($state): string => is_array($state) ? implode(', ', $state) : (string) $state)
                    ->wrap(),
                TextColumn::make('last_used_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Never'),
            ])
            ->recordActions([
                EditAction::make(),
                self::tokenAction('issueToken', 'Issue token', 'issue'),
                self::tokenAction('rotateToken', 'Rotate token', 'rotate'),
                Action::make('revokeToken')
                    ->label('Revoke')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PartnerClient $record): bool => auth()->user()?->can('revokeToken', $record) ?? false)
                    ->action(function (PartnerClient $record): void {
                        app(PartnerTokenService::class)->revoke($record);

                        Notification::make()
                            ->title('Partner token revoked')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartnerClients::route('/'),
            'create' => CreatePartnerClient::route('/create'),
            'edit' => EditPartnerClient::route('/{record}/edit'),
        ];
    }

    private static function tokenAction(
        string $name,
        string $label,
        string $method,
    ): Action {
        return Action::make($name)
            ->label($label)
            ->requiresConfirmation()
            ->visible(fn (PartnerClient $record): bool => auth()->user()?->can($name, $record) ?? false)
            ->action(function (PartnerClient $record) use ($label, $method): void {
                $token = app(PartnerTokenService::class)->{$method}($record);

                Notification::make()
                    ->title($label.' completed')
                    ->body('Copy this token now. It will not be shown again: '.$token)
                    ->persistent()
                    ->success()
                    ->send();
            });
    }
}
