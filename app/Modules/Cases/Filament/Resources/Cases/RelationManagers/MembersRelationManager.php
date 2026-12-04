<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\RelationManagers;

use App\Modules\Cases\Models\CaseMember;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use InvalidArgumentException;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $title = 'Assignments';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Member')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge(),
                TextColumn::make('assigned_at')
                    ->dateTime(),
                TextColumn::make('assigner.name')
                    ->label('Assigned by')
                    ->placeholder('-'),
            ])
            ->headerActions([
                Action::make('assign')
                    ->label('Assign member')
                    ->authorize('assign', $this->getOwnerRecord())
                    ->schema([
                        Select::make('user_id')
                            ->label('User')
                            ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable()
                            ->required(),
                        Select::make('role')
                            ->options(CaseMember::roles())
                            ->default(CaseMember::ROLE_INVESTIGATOR)
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $case = $this->getOwnerRecord();
                        $actor = auth()->user();
                        $assignee = User::query()->find($data['user_id']);

                        if (! $case instanceof CaseRecord || ! $actor instanceof User || ! $assignee instanceof User) {
                            return;
                        }

                        try {
                            app(CaseService::class)->assign($case, $assignee, $actor, $data['role']);
                            Notification::make()->title('Assignment saved')->success()->send();
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->title($exception->getMessage())->danger()->send();
                        }
                    }),
            ]);
    }
}
