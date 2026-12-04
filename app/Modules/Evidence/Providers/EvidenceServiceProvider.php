<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Evidence\Policies\EvidenceFilePolicy;
use Illuminate\Support\Facades\Gate;

final class EvidenceServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Evidence';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(EvidenceFile::class, EvidenceFilePolicy::class);
    }
}
