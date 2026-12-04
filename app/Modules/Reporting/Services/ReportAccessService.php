<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Services;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\Report;
use Illuminate\Http\Request;

final class ReportAccessService
{
    public static function sessionKey(Report $report): string
    {
        return 'reports.access.'.$report->public_id;
    }

    public function canView(Report $report, ?User $user, bool $sessionGranted): bool
    {
        if ($user !== null) {
            return $user->can('reports.view') || $report->reporter_id === $user->getKey();
        }

        return $sessionGranted;
    }

    public function canViewEvidence(Report $report, ?User $user, bool $sessionGranted): bool
    {
        if ($sessionGranted) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        return $user->can('evidence.download') || $report->reporter_id === $user->getKey();
    }

    public function canUploadEvidence(Report $report, ?User $user, bool $sessionGranted): bool
    {
        if ($user !== null && $user->can('evidence.upload')) {
            return true;
        }

        if ($user !== null && $report->reporter_id === $user->getKey()) {
            return true;
        }

        return $sessionGranted;
    }

    public function sessionGranted(Request $request, Report $report): bool
    {
        return (bool) $request->session()->get(self::sessionKey($report), false);
    }

    public function grant(Request $request, Report $report): void
    {
        $request->session()->put(self::sessionKey($report), true);
    }
}
