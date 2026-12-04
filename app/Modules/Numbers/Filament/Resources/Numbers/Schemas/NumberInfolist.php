<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers\Schemas;

use App\Modules\Numbers\Models\NumberProfile;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NumberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('public_id'),
                TextEntry::make('masked')
                    ->label('Number'),
                TextEntry::make('type'),
                TextEntry::make('operator')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('report_count')
                    ->numeric(),
                TextEntry::make('verified_report_count')
                    ->numeric(),
                TextEntry::make('last_reported_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('metadata')
                    ->formatStateUsing(fn (?array $state): string => $state === null ? '-' : json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))
                    ->visible(fn (NumberProfile $record): bool => $record->metadata !== null),
            ]);
    }
}
