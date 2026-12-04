<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerRequests;

use App\Modules\Partners\Filament\Resources\PartnerRequests\Pages\ListPartnerRequests;
use App\Modules\Partners\Models\PartnerRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PartnerRequestResource extends Resource
{
    protected static ?string $model = PartnerRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = 'Partners';

    protected static ?string $navigationLabel = 'Partner requests';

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
                    ->placeholder('Unauthenticated')
                    ->searchable(),
                TextColumn::make('method')
                    ->badge(),
                TextColumn::make('path')
                    ->searchable(),
                TextColumn::make('status_code')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 500 => 'danger',
                        $state >= 400 => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('request_id')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('ip_address')
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartnerRequests::route('/'),
        ];
    }
}
