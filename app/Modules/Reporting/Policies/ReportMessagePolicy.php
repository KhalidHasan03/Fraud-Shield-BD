<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\ReportMessage;

class ReportMessagePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('reports.view');
    }

    public function view(User $actor, ReportMessage $message): bool
    {
        return $actor->can('reports.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('reports.triage') || $actor->can('reports.request_info');
    }

    public function update(User $actor, ReportMessage $message): bool
    {
        return false;
    }

    public function delete(User $actor, ReportMessage $message): bool
    {
        return false;
    }
}
