<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Pages;

use App\Modules\Cases\Filament\Resources\Cases\CaseResource;
use App\Modules\Cases\Models\CaseMember;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use App\Modules\Organizations\Models\Organization;
use App\Modules\Reporting\Models\Report;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use InvalidArgumentException;

class ViewCase extends ViewRecord
{
    protected static string $resource = CaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('triage')
                ->label('Triage')
                ->requiresConfirmation()
                ->schema([
                    Select::make('priority')
                        ->options(CaseRecord::priorities())
                        ->required()
                        ->default(fn (CaseRecord $record): string => $record->priority),
                ])
                ->authorize('triage')
                ->visible(fn (CaseRecord $record): bool => auth()->user()?->can('triage', $record) ?? false)
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $this->runCaseAction(fn (User $actor) => $service->triage($record, $actor, $data['priority'] ?? null));
                }),
            Action::make('startInvestigation')
                ->label('Start investigation')
                ->color('info')
                ->requiresConfirmation()
                ->authorize('investigate')
                ->visible(fn (CaseRecord $record): bool => $record->status === CaseRecord::STATUS_TRIAGED
                    && (auth()->user()?->can('investigate', $record) ?? false))
                ->action(function (CaseRecord $record, CaseService $service): void {
                    $this->runCaseAction(fn (User $actor) => $service->startInvestigation($record, $actor));
                }),
            Action::make('assign')
                ->label('Assign investigator')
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
                ->authorize('assign')
                ->visible(fn (CaseRecord $record): bool => auth()->user()?->can('assign', $record) ?? false)
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $assignee = User::query()->find($data['user_id']);

                    if (! $assignee instanceof User) {
                        Notification::make()->title('User not found')->danger()->send();

                        return;
                    }

                    $this->runCaseAction(fn (User $actor) => $service->assign($record, $assignee, $actor, $data['role']));
                }),
            Action::make('linkReport')
                ->label('Link report')
                ->schema([
                    TextInput::make('reference')
                        ->label('Report reference')
                        ->required()
                        ->maxLength(40),
                    Textarea::make('reason')
                        ->label('Reason when linked to another case')
                        ->rows(2),
                ])
                ->authorize('investigate')
                ->visible(fn (CaseRecord $record): bool => auth()->user()?->can('investigate', $record) ?? false)
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $report = Report::query()->where('reference', $data['reference'])->first();

                    if (! $report instanceof Report) {
                        Notification::make()->title('Report not found')->danger()->send();

                        return;
                    }

                    $this->runCaseAction(fn (User $actor) => $service->linkReport($record, $report, $actor, $data['reason'] ?? null));
                }),
            Action::make('refer')
                ->label('Send referral')
                ->color('warning')
                ->schema([
                    Select::make('organization_id')
                        ->label('Partner organization')
                        ->options(fn (): array => Organization::query()->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->required(),
                    Textarea::make('summary')
                        ->required()
                        ->rows(3),
                ])
                ->authorize('refer')
                ->visible(fn (CaseRecord $record): bool => $record->status === CaseRecord::STATUS_INVESTIGATING
                    && (auth()->user()?->can('refer', $record) ?? false))
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $organization = Organization::query()->find($data['organization_id']);

                    if (! $organization instanceof Organization) {
                        Notification::make()->title('Organization not found')->danger()->send();

                        return;
                    }

                    $this->runCaseAction(fn (User $actor) => $service->sendReferral($record, $organization, $actor, $data['summary']));
                }),
            Action::make('resolve')
                ->label('Resolve')
                ->color('success')
                ->schema([
                    Select::make('outcome')
                        ->options(CaseRecord::outcomes())
                        ->required(),
                    Textarea::make('summary')
                        ->label('Findings summary')
                        ->rows(4),
                ])
                ->authorize('resolve')
                ->visible(fn (CaseRecord $record): bool => in_array($record->status, [
                    CaseRecord::STATUS_INVESTIGATING,
                    CaseRecord::STATUS_PENDING_PARTNER,
                ], true) && (auth()->user()?->can('resolve', $record) ?? false))
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $this->runCaseAction(fn (User $actor) => $service->resolve($record, $actor, $data['outcome'], $data['summary'] ?? null));
                }),
            Action::make('close')
                ->label('Close case')
                ->color('danger')
                ->schema([
                    Textarea::make('reason')
                        ->required()
                        ->rows(4),
                ])
                ->authorize('close')
                ->visible(fn (CaseRecord $record): bool => in_array($record->status, [
                    CaseRecord::STATUS_INVESTIGATING,
                    CaseRecord::STATUS_PENDING_PARTNER,
                    CaseRecord::STATUS_RESOLVED,
                ], true) && (auth()->user()?->can('close', $record) ?? false))
                ->action(function (CaseRecord $record, array $data, CaseService $service): void {
                    $this->runCaseAction(fn (User $actor) => $service->close($record, $actor, $data['reason']));
                }),
            Action::make('archive')
                ->label('Archive')
                ->color('gray')
                ->requiresConfirmation()
                ->authorize('archive')
                ->visible(fn (CaseRecord $record): bool => $record->status === CaseRecord::STATUS_CLOSED
                    && (auth()->user()?->can('archive', $record) ?? false))
                ->action(function (CaseRecord $record, CaseService $service): void {
                    $this->runCaseAction(fn (User $actor) => $service->archive($record, $actor));
                }),
        ];
    }

    /**
     * @param  callable(User): mixed  $callback
     */
    private function runCaseAction(callable $callback): void
    {
        $actor = auth()->user();

        if (! $actor instanceof User) {
            return;
        }

        try {
            $callback($actor);
            $this->record->refresh();
            Notification::make()->title('Case updated')->success()->send();
        } catch (InvalidArgumentException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();
        }
    }
}
