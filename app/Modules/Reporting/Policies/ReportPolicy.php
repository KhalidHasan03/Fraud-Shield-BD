<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;

class ReportPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('reports.view');
    }

    public function view(User $actor, Report $report): bool
    {
        return $actor->can('reports.view') || $report->reporter_id === $actor->getKey();
    }

    public function create(User $actor): bool
    {
        return false;
    }

    public function update(User $actor, Report $report): bool
    {
        return $actor->can('reports.triage');
    }

    public function delete(User $actor, Report $report): bool
    {
        return false;
    }

    public function triage(User $actor, Report $report): bool
    {
        return $actor->can('reports.triage');
    }

    public function requestInfo(User $actor, Report $report): bool
    {
        return $actor->can('reports.request_info');
    }

    public function verify(User $actor, Report $report): bool
    {
        return $actor->can('reports.verify');
    }

    public function reject(User $actor, Report $report): bool
    {
        return $actor->can('reports.reject');
    }

    public function markDuplicate(User $actor, Report $report): bool
    {
        return $actor->can('reports.merge');
    }

    public function export(User $actor): bool
    {
        return $actor->can('reports.export');
    }

    public function restore(User $actor, Report $report): bool
    {
        return false;
    }

    public function forceDelete(User $actor, Report $report): bool
    {
        return false;
    }
}
