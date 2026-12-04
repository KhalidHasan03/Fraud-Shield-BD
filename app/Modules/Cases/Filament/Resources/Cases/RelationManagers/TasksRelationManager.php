<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\RelationManagers;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Models\CaseTask;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use InvalidArgumentException;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';

    protected static ?string $title = 'Tasks';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('assignee.name')
                    ->label('Assignee')
                    ->placeholder('Unassigned'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CaseTask::statuses()[$state] ?? $state),
                TextColumn::make('due_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextColumn::make('completed_at')
                    ->dateTime()
                    ->placeholder('-'),
            ])
            ->headerActions([
                Action::make('addTask')
                    ->label('Add task')
                    ->authorize('update', $this->getOwnerRecord())
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(180),
                        Textarea::make('description')
                            ->rows(3),
                        Select::make('assigned_to')
                            ->label('Assignee')
                            ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable(),
                        DateTimePicker::make('due_at'),
                    ])
                    ->action(function (array $data): void {
                        $case = $this->getOwnerRecord();
                        $actor = auth()->user();

                        if (! $case instanceof CaseRecord || ! $actor instanceof User) {
                            return;
                        }

                        try {
                            app(CaseService::class)->addTask(
                                $case,
                                $actor,
                                $data['title'],
                                $data['description'] ?? null,
                                isset($data['assigned_to']) ? (int) $data['assigned_to'] : null,
                                $data['due_at'] ?? null,
                            );
                            Notification::make()->title('Task added')->success()->send();
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->title($exception->getMessage())->danger()->send();
                        }
                    }),
            ])
            ->recordActions([
                Action::make('complete')
                    ->label('Complete')
                    ->color('success')
                    ->authorize('update', $this->getOwnerRecord())
                    ->visible(fn (CaseTask $record): bool => $record->status !== CaseTask::STATUS_COMPLETED)
                    ->action(function (CaseTask $record): void {
                        $case = $this->getOwnerRecord();
                        $actor = auth()->user();

                        if (! $case instanceof CaseRecord || ! $actor instanceof User) {
                            return;
                        }

                        try {
                            app(CaseService::class)->completeTask($case, $record, $actor);
                            Notification::make()->title('Task completed')->success()->send();
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->title($exception->getMessage())->danger()->send();
                        }
                    }),
            ]);
    }
}
