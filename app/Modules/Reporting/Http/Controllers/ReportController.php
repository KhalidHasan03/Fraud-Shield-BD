<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use App\Modules\Reporting\Services\ReportAccessService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ReportController extends Controller
{
    public function show(Request $request, Report $report, ReportAccessService $access): View
    {
        $sessionGranted = $access->sessionGranted($request, $report);

        abort_unless($access->canView($report, $request->user(), $sessionGranted), 403);

        $messages = $report->messages()
            ->where('visibility', 'public')
            ->orderBy('created_at')
            ->get();

        $canViewEvidence = $access->canViewEvidence($report, $request->user(), $sessionGranted);

        $report->load('numberProfile');

        if ($canViewEvidence) {
            $report->load('evidence');
        }

        return view('reports.show', [
            'report' => $report,
            'messages' => $messages,
            'accessGranted' => $sessionGranted,
            'canViewEvidence' => $canViewEvidence,
            'canUpload' => $access->canUploadEvidence($report, $request->user(), $sessionGranted),
        ]);
    }

    public function storeMessage(Request $request, Report $report, ReportAccessService $access): RedirectResponse
    {
        $sessionGranted = $access->sessionGranted($request, $report);

        abort_unless($access->canView($report, $request->user(), $sessionGranted), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        ReportMessage::query()->create([
            'report_id' => $report->getKey(),
            'sender_type' => $request->user() === null ? 'reporter' : 'user',
            'sender_id' => $request->user()?->getKey(),
            'direction' => 'inbound',
            'visibility' => 'public',
            'body' => $validated['body'],
        ]);

        return back()->with('status', __('report.flash.message_sent'));
    }
}
