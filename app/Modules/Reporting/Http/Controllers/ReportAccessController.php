<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Services\ReportAccessService;
use App\Modules\Reporting\Services\ReportSubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ReportAccessController extends Controller
{
    public function __invoke(
        Request $request,
        string $report,
        ReportSubmissionService $submissions,
        ReportAccessService $access,
    ): RedirectResponse {
        $record = Report::query()->where('reference', $report)->firstOrFail();

        if ($record->status === Report::STATUS_AWAITING_CONTACT) {
            $record = $submissions->markContactVerified($record);
        }

        $access->grant($request, $record);

        return redirect()
            ->route('reports.show', $record)
            ->with('status', __('report.flash.access_granted'));
    }
}
