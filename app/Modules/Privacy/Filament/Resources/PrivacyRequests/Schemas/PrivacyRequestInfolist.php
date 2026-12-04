<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests\Schemas;

use App\Modules\Privacy\Models\PrivacyRequest;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PrivacyRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('public_id'),
                TextEntry::make('user.name')
                    ->label('Account')
                    ->placeholder('Unlinked account'),
                TextEntry::make('email'),
                TextEntry::make('type')
                    ->formatStateUsing(fn (string $state): string => PrivacyRequest::types()[$state] ?? $state),
                TextEntry::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PrivacyRequest::statuses()[$state] ?? $state),
                TextEntry::make('details')
                    ->placeholder('-'),
                TextEntry::make('response_notes')
                    ->placeholder('-'),
                TextEntry::make('handler.name')
                    ->label('Handled by')
                    ->placeholder('-'),
                TextEntry::make('due_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('completed_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
