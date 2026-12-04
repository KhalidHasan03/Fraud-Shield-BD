<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Schemas;

use App\Modules\Cases\Models\CaseRecord;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Case')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('reference')
                            ->copyable(),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => CaseRecord::statuses()[$state] ?? $state),
                        TextEntry::make('priority')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => CaseRecord::priorities()[$state] ?? $state),
                        TextEntry::make('leadInvestigator.name')
                            ->label('Lead investigator')
                            ->placeholder('Unassigned'),
                        TextEntry::make('title')
                            ->columnSpanFull(),
                        TextEntry::make('summary')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('outcome')
                            ->formatStateUsing(fn (?string $state): string => CaseRecord::outcomes()[$state] ?? ($state ?? '-'))
                            ->placeholder('-'),
                        TextEntry::make('closure_reason')
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),
                Section::make('Lifecycle')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('openedBy.name')
                            ->label('Opened by')
                            ->placeholder('-'),
                        TextEntry::make('opened_at')
                            ->dateTime(),
                        TextEntry::make('triaged_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('resolved_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('closed_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('archived_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
