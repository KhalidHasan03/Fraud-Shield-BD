<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\RelationManagers;

use App\Modules\Cases\Models\CaseNote;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';

    protected static ?string $title = 'Notes';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query): Builder {
                $user = auth()->user();
                $case = $this->getOwnerRecord();

                if (! $user instanceof User || ! $case instanceof CaseRecord) {
                    return $query->whereRaw('1 = 0');
                }

                if ($user->hasAnyRole(['super_admin', 'administrator'])) {
                    return $query;
                }

                if ($case->lead_investigator_id === $user->getKey() || $user->can('cases.assign')) {
                    return $query->whereIn('visibility', [CaseNote::VISIBILITY_CASE, CaseNote::VISIBILITY_LEAD]);
                }

                return $query->where('visibility', CaseNote::VISIBILITY_CASE);
            })
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->placeholder('System'),
                TextColumn::make('visibility')
                    ->badge(),
                TextColumn::make('body')
                    ->wrap(),
            ])
            ->headerActions([
                Action::make('addNote')
                    ->label('Add note')
                    ->authorize('note', $this->getOwnerRecord())
                    ->schema([
                        Textarea::make('body')
                            ->required()
                            ->rows(4),
                        Select::make('visibility')
                            ->options(CaseNote::visibilities())
                            ->default(CaseNote::VISIBILITY_CASE)
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $case = $this->getOwnerRecord();
                        $actor = auth()->user();

                        if (! $case instanceof CaseRecord || ! $actor instanceof User) {
                            return;
                        }

                        try {
                            app(CaseService::class)->addNote($case, $actor, $data['body'], $data['visibility']);
                            Notification::make()->title('Note added')->success()->send();
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->title($exception->getMessage())->danger()->send();
                        }
                    }),
            ]);
    }
}
