<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\Schemas;

use App\Modules\Reporting\Models\Report;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReportInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Report')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('reference')
                            ->copyable(),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Report::statuses()[$state] ?? $state),
                        TextEntry::make('incident_type')
                            ->formatStateUsing(fn (string $state): string => Report::incidentTypes()[$state] ?? $state),
                        TextEntry::make('normalized_number')
                            ->label('Reported number')
                            ->placeholder('-'),
                        TextEntry::make('numberProfile.status')
                            ->label('Number status')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('title')
                            ->columnSpanFull(),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                        TextEntry::make('occurred_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('amount')
                            ->money('BDT')
                            ->placeholder('-'),
                        TextEntry::make('location')
                            ->placeholder('-'),
                        TextEntry::make('division.name_en')
                            ->label('Division')
                            ->placeholder('-'),
                        TextEntry::make('district.name_en')
                            ->label('District')
                            ->placeholder('-'),
                        TextEntry::make('channel')
                            ->placeholder('-'),
                        TextEntry::make('partnerClient.name')
                            ->label('Partner client')
                            ->placeholder('-'),
                        TextEntry::make('external_reference')
                            ->label('External reference')
                            ->placeholder('-'),
                    ]),
                Section::make('Reporter')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('contact_name')
                            ->placeholder('-'),
                        TextEntry::make('contact_email')
                            ->placeholder('-'),
                        TextEntry::make('contact_phone')
                            ->placeholder('-'),
                        TextEntry::make('contact_verified_at')
                            ->dateTime()
                            ->placeholder('Not verified'),
                        TextEntry::make('reporter.name')
                            ->label('Account')
                            ->placeholder('Guest'),
                        TextEntry::make('submitted_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
                Section::make('Moderation')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('triaged_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('duplicate_hits')
                            ->numeric(),
                        TextEntry::make('duplicateOf.reference')
                            ->label('Duplicate of')
                            ->placeholder('-'),
                        TextEntry::make('metadata')
                            ->formatStateUsing(fn (?array $state): string => $state === null ? '-' : json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
