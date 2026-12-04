<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Filament\Resources\EvidenceFiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EvidenceFileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Evidence file')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('original_name')
                            ->columnSpanFull(),
                        TextEntry::make('report.reference')
                            ->label('Report'),
                        TextEntry::make('uploader.name')
                            ->label('Uploaded by')
                            ->placeholder('Guest'),
                        TextEntry::make('mime_type')
                            ->label('MIME type'),
                        TextEntry::make('size_bytes')
                            ->label('Size')
                            ->formatStateUsing(fn (int $state): string => number_format($state / 1024, 1).' KB'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('scan_status')
                            ->label('Scan status')
                            ->badge(),
                        TextEntry::make('sha256')
                            ->copyable()
                            ->columnSpanFull(),
                        TextEntry::make('metadata')
                            ->formatStateUsing(fn (?array $state): string => $state === null ? '-' : json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->dateTime(),
                    ]),
            ]);
    }
}
