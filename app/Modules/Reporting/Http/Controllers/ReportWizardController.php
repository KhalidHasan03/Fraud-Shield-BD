<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use App\Modules\Location\Services\LocationService;
use App\Modules\Numbers\Support\PhoneNumberNormalizer;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportDraft;
use App\Modules\Reporting\Notifications\ReportContactVerificationNotification;
use App\Modules\Reporting\Services\ReportAccessService;
use App\Modules\Reporting\Services\ReportDraftService;
use App\Modules\Reporting\Services\ReportSubmissionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

final class ReportWizardController extends Controller
{
    public function create(Request $request, ReportDraftService $drafts): View
    {
        $draft = $this->draft($request, $drafts);

        return view('reports.create', [
            'data' => $draft === null ? [] : $draft->data,
            'incidentTypes' => Report::incidentTypes(),
            'divisions' => Division::query()->orderBy('name_en')->get(),
            'districtsByDivision' => District::query()
                ->with('division')
                ->orderBy('name_en')
                ->get()
                ->groupBy(fn (District $district): string => $district->division?->displayName() ?? ''),
        ]);
    }

    public function storeStepOne(Request $request, ReportDraftService $drafts): RedirectResponse
    {
        $validated = $request->validate([
            'incident_type' => ['required', 'string', 'in:'.implode(',', array_keys(Report::incidentTypes()))],
            'number' => ['required', 'string', 'max:32'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'occurred_at' => ['nullable', 'date', 'before_or_equal:today'],
            'location' => ['nullable', 'string', 'max:180'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'channel' => ['nullable', 'string', 'max:40'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ]);

        $normalized = app(PhoneNumberNormalizer::class)->normalize($validated['number']);

        if ($normalized === null) {
            return back()
                ->withErrors(['number' => __('report.validation.number')])
                ->withInput();
        }

        try {
            $coarse = app(LocationService::class)->coarsen(
                isset($validated['division_id']) ? (int) $validated['division_id'] : null,
                isset($validated['district_id']) ? (int) $validated['district_id'] : null,
            );
        } catch (\InvalidArgumentException $exception) {
            return back()
                ->withErrors(['district_id' => $exception->getMessage()])
                ->withInput();
        }

        $draft = $this->draft($request, $drafts) ?? $drafts->start($request->user());
        $request->session()->put('report_draft', $draft->token);

        $drafts->update($draft, array_merge($validated, $coarse, [
            'number' => $normalized,
            'step' => 2,
        ]));

        return redirect()->route('reports.contact');
    }

    public function contact(Request $request, ReportDraftService $drafts): View|RedirectResponse
    {
        $draft = $this->draft($request, $drafts);

        if ($draft === null) {
            return redirect()->route('reports.create');
        }

        return view('reports.contact', [
            'data' => $draft->data,
            'user' => $request->user(),
        ]);
    }

    public function storeContact(Request $request, ReportDraftService $drafts): RedirectResponse
    {
        $draft = $this->draft($request, $drafts);

        if ($draft === null) {
            return redirect()->route('reports.create');
        }

        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:180'],
            'contact_email' => ['required', 'email', 'max:180'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
        ]);

        $drafts->update($draft, $validated + ['step' => 3]);

        return redirect()->route('reports.review');
    }

    public function review(Request $request, ReportDraftService $drafts): View|RedirectResponse
    {
        $draft = $this->draft($request, $drafts);

        if ($draft === null) {
            return redirect()->route('reports.create');
        }

        return view('reports.review', [
            'data' => $draft->data,
            'user' => $request->user(),
            'incidentTypes' => Report::incidentTypes(),
            'locationLabel' => $this->locationLabel($draft->data),
        ]);
    }

    public function submit(
        Request $request,
        ReportDraftService $drafts,
        ReportSubmissionService $submissions,
        ReportAccessService $access,
    ): RedirectResponse {
        $draft = $this->draft($request, $drafts);

        if ($draft === null) {
            return redirect()->route('reports.create');
        }

        $data = $draft->data;

        if (! isset($data['incident_type'], $data['number'], $data['title'], $data['description'], $data['contact_email'])) {
            return redirect()->route('reports.create');
        }

        $report = $submissions->submit($draft, $data, $request->user());

        if ($report->contact_verified_at === null && $report->contact_email !== null) {
            Notification::route('mail', $report->contact_email)
                ->notify(new ReportContactVerificationNotification(
                    URL::temporarySignedRoute('reports.access', now()->addDays(7), ['report' => $report->reference]),
                    $report->reference,
                ));
        }

        $drafts->discard($draft);
        $request->session()->forget('report_draft');
        $access->grant($request, $report);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', $report->contact_verified_at === null
                ? __('report.flash.verify_contact')
                : __('report.flash.submitted'));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function locationLabel(array $data): ?string
    {
        if (isset($data['district_id'])) {
            $district = District::query()->with('division')->find($data['district_id']);

            if ($district !== null) {
                $divisionName = $district->division?->displayName();

                return $divisionName === null
                    ? $district->displayName()
                    : $district->displayName().', '.$divisionName;
            }
        }

        if (isset($data['division_id'])) {
            return Division::query()->find($data['division_id'])?->displayName();
        }

        return null;
    }

    private function draft(Request $request, ReportDraftService $drafts): ?ReportDraft
    {
        $token = $request->session()->get('report_draft');

        return is_string($token) ? $drafts->find($token) : null;
    }
}
