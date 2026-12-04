<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests\Tables;

use App\Modules\Privacy\Models\PrivacyRequest;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PrivacyRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('public_id')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Account')
                    ->placeholder('Unlinked')
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('type')
                    ->formatStateUsing(fn (string $state): string => PrivacyRequest::types()[$state] ?? $state),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PrivacyRequest::statuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        PrivacyRequest::STATUS_COMPLETED => 'success',
                        PrivacyRequest::STATUS_REJECTED => 'danger',
                        PrivacyRequest::STATUS_IN_REVIEW => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('due_at')
                    ->dateTime()
                    ->color(fn (PrivacyRequest $record): string => $record->isOverdue() ? 'danger' : 'gray')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(PrivacyRequest::types()),
                SelectFilter::make('status')
                    ->options(PrivacyRequest::statuses()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
