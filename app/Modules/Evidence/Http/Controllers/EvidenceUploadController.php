<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Evidence\Services\EvidenceService;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Services\ReportAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class EvidenceUploadController extends Controller
{
    public function __invoke(
        Request $request,
        Report $report,
        EvidenceService $evidence,
        ReportAccessService $access,
    ): RedirectResponse {
        abort_unless(
            $access->canUploadEvidence($report, $request->user(), $access->sessionGranted($request, $report)),
            403,
        );

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $evidence->upload($report, $validated['file'], $request->user());

        return back()->with('status', __('evidence.flash.uploaded'));
    }
}
