<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Policies;

use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;

class EvidenceFilePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('evidence.view');
    }

    public function view(User $actor, EvidenceFile $evidence): bool
    {
        return $actor->can('evidence.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('evidence.upload');
    }

    public function update(User $actor, EvidenceFile $evidence): bool
    {
        return false;
    }

    public function delete(User $actor, EvidenceFile $evidence): bool
    {
        return $actor->can('evidence.delete');
    }

    public function download(User $actor, EvidenceFile $evidence): bool
    {
        return $actor->can('evidence.download');
    }

    public function quarantine(User $actor, EvidenceFile $evidence): bool
    {
        return $actor->can('evidence.quarantine');
    }
}
