<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Filament\Resources\RiskSignals\Schemas;

use App\Modules\Intelligence\Models\RiskSignal;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RiskSignalInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Signal')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('public_id')
                            ->label('Signal')
                            ->copyable(),
                        TextEntry::make('rule_key')
                            ->label('Rule'),
                        TextEntry::make('subject_type')
                            ->label('Subject type')
                            ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                        TextEntry::make('subject_id')
                            ->label('Subject ID'),
                        TextEntry::make('severity')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => RiskSignal::severities()[$state] ?? $state),
                        TextEntry::make('score')
                            ->numeric(),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => RiskSignal::statuses()[$state] ?? $state),
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('explanation')
                            ->columnSpanFull(),
                    ]),
                Section::make('Rule output')
                    ->schema([
                        TextEntry::make('metadata')
                            ->formatStateUsing(fn (?array $state): string => $state === null ? '-' : json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))
                            ->columnSpanFull(),
                    ]),
                Section::make('Analyst review')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('reviewedBy.name')
                            ->label('Reviewed by')
                            ->placeholder('-'),
                        TextEntry::make('reviewed_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('review_reason')
                            ->label('Review reason')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
