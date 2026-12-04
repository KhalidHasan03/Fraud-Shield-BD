<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\IntegrationAuthorizations;

use App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\Pages\CreateIntegrationAuthorization;
use App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\Pages\EditIntegrationAuthorization;
use App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\Pages\ListIntegrationAuthorizations;
use App\Modules\Partners\Models\IntegrationAuthorization;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IntegrationAuthorizationResource extends Resource
{
    protected static ?string $model = IntegrationAuthorization::class;

    protected static ?string $recordTitleAttribute = 'authorization_reference';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Partners';

    protected static ?string $navigationLabel = 'Integration authorizations';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('provider')
                    ->options(IntegrationAuthorization::providers())
                    ->required(),
                Select::make('organization_id')
                    ->relationship('organization', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->options(IntegrationAuthorization::statuses())
                    ->required()
                    ->default(IntegrationAuthorization::STATUS_PENDING),
                TextInput::make('authorization_reference')
                    ->required()
                    ->maxLength(120),
                TagsInput::make('scopes'),
                Textarea::make('notes')
                    ->maxLength(5000)
                    ->columnSpanFull(),
                DateTimePicker::make('reviewed_at'),
                Hidden::make('authorized_by')
                    ->default(fn () => auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('provider')
                    ->formatStateUsing(fn (string $state): string => IntegrationAuthorization::providers()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('organization.name')
                    ->label('Organization')
                    ->placeholder('Platform-wide'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        IntegrationAuthorization::STATUS_AUTHORIZED => 'success',
                        IntegrationAuthorization::STATUS_REVOKED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('authorization_reference')
                    ->searchable(),
                TextColumn::make('reviewed_at')
                    ->dateTime()
                    ->placeholder('-'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIntegrationAuthorizations::route('/'),
            'create' => CreateIntegrationAuthorization::route('/create'),
            'edit' => EditIntegrationAuthorization::route('/{record}/edit'),
        ];
    }
}
