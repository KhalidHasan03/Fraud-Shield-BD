<?php

declare(strict_types=1);

namespace App\Modules\Cases\Policies;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Identity\Models\User;

class CasePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('cases.view');
    }

    public function view(User $actor, CaseRecord $case): bool
    {
        return $actor->can('cases.view') && $this->canAccess($actor, $case);
    }

    public function create(User $actor): bool
    {
        return $actor->can('cases.create');
    }

    public function update(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && $actor->can('cases.note')
            && $this->canAccess($actor, $case);
    }

    public function delete(User $actor, CaseRecord $case): bool
    {
        return false;
    }

    public function assign(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && $actor->can('cases.assign')
            && $this->canAccess($actor, $case);
    }

    public function triage(User $actor, CaseRecord $case): bool
    {
        return $case->status === CaseRecord::STATUS_OPEN
            && ($actor->can('cases.create') || $actor->can('cases.assign'))
            && $this->canAccess($actor, $case);
    }

    public function investigate(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && ($actor->can('cases.resolve') || $actor->can('cases.assign'))
            && $this->canAccess($actor, $case);
    }

    public function refer(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && $actor->can('cases.assign')
            && $this->canAccess($actor, $case);
    }

    public function note(User $actor, CaseRecord $case): bool
    {
        return $actor->can('cases.note') && $this->canAccess($actor, $case);
    }

    public function resolve(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && $actor->can('cases.resolve')
            && $this->canAccess($actor, $case);
    }

    public function close(User $actor, CaseRecord $case): bool
    {
        return $case->isMutable()
            && $actor->can('cases.close')
            && $this->canAccess($actor, $case);
    }

    public function archive(User $actor, CaseRecord $case): bool
    {
        return $actor->can('cases.archive') && $this->canAccess($actor, $case);
    }

    public function export(User $actor): bool
    {
        return $actor->can('cases.export');
    }

    public function restore(User $actor, CaseRecord $case): bool
    {
        return false;
    }

    public function forceDelete(User $actor, CaseRecord $case): bool
    {
        return false;
    }

    private function canAccess(User $actor, CaseRecord $case): bool
    {
        return $case->lead_investigator_id === $actor->getKey()
            || $case->hasMember($actor)
            || $actor->can('cases.assign')
            || $actor->can('cases.close')
            || $actor->can('audit.view');
    }
}
