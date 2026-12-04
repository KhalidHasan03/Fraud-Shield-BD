<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Notifications\ReportContactVerificationNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

final class ReportTrackingController extends Controller
{
    public function create(): View
    {
        return view('reports.track');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:180'],
        ]);

        $report = Report::query()
            ->where('reference', $validated['reference'])
            ->whereRaw('LOWER(contact_email) = ?', [mb_strtolower($validated['email'])])
            ->first();

        if ($report !== null && $report->contact_email !== null) {
            Notification::route('mail', $report->contact_email)
                ->notify(new ReportContactVerificationNotification(
                    URL::temporarySignedRoute('reports.access', now()->addDays(7), ['report' => $report->reference]),
                    $report->reference,
                ));
        }

        return back()->with('status', __('report.flash.tracking_sent'));
    }
}
