<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Filament\Resources\RiskSignals\Tables;

use App\Modules\Intelligence\Models\RiskSignal;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RiskSignalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('public_id')
                    ->label('Signal')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('rule_key')
                    ->label('Rule')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('Subject')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->description(fn (RiskSignal $record): string => '#'.$record->subject_id),
                TextColumn::make('severity')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        RiskSignal::SEVERITY_LOW => 'gray',
                        RiskSignal::SEVERITY_MEDIUM => 'warning',
                        RiskSignal::SEVERITY_HIGH => 'danger',
                        RiskSignal::SEVERITY_CRITICAL => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => RiskSignal::severities()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('score')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => RiskSignal::statuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        RiskSignal::STATUS_CONFIRMED => 'success',
                        RiskSignal::STATUS_DISMISSED => 'gray',
                        RiskSignal::STATUS_REVIEWING => 'warning',
                        default => 'info',
                    })
                    ->sortable(),
                TextColumn::make('explanation')
                    ->limit(60)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('reviewedBy.name')
                    ->label('Reviewed by')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(RiskSignal::statuses()),
                SelectFilter::make('severity')
                    ->options(RiskSignal::severities()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('No risk signals')
            ->emptyStateDescription('Signals appear here after an enabled rule evaluates a subject.');
    }
}
