<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\WebhookDeliveries;

use App\Modules\Partners\Filament\Resources\WebhookDeliveries\Pages\ListWebhookDeliveries;
use App\Modules\Partners\Models\WebhookDelivery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class WebhookDeliveryResource extends Resource
{
    protected static ?string $model = WebhookDelivery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static string|\UnitEnum|null $navigationGroup = 'Partners';

    protected static ?string $navigationLabel = 'Webhooks';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('partnerClient.name')
                    ->label('Client')
                    ->searchable(),
                TextColumn::make('event')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        WebhookDelivery::STATUS_DELIVERED => 'success',
                        WebhookDelivery::STATUS_FAILED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('attempts'),
                TextColumn::make('delivered_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextColumn::make('delivery_id')
                    ->searchable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWebhookDeliveries::route('/'),
        ];
    }
}
