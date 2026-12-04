<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Privacy\Services\PrivacyExportService;
use App\Modules\Privacy\Services\PrivacyRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class PrivacyRequestController extends Controller
{
    public function export(Request $request, PrivacyRequestService $service, PrivacyExportService $exporter): StreamedResponse
    {
        $user = $this->currentUser($request);

        $service->recordExport($user);

        return $exporter->download($user);
    }

    public function store(Request $request, PrivacyRequestService $service, AuditLogger $audit): RedirectResponse
    {
        $user = $this->currentUser($request);

        $data = $request->validate([
            'type' => ['required', Rule::in([PrivacyRequest::TYPE_CORRECTION, PrivacyRequest::TYPE_DELETION])],
            'details' => ['required', 'string', 'min:10', 'max:5000'],
            'password' => ['nullable', 'string'],
        ]);

        if ($data['type'] === PrivacyRequest::TYPE_DELETION) {
            $request->validate([
                'password' => ['required', 'current_password'],
            ]);
        }

        $exists = PrivacyRequest::query()
            ->where('user_id', $user->getKey())
            ->where('type', $data['type'])
            ->open()
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'type' => __('privacy.request_exists'),
            ]);
        }

        $service->submit($user, $data['type'], $data['details']);

        if ($data['type'] === PrivacyRequest::TYPE_DELETION) {
            $before = ['status' => $user->status];
            $user->forceFill(['status' => User::STATUS_DEACTIVATED])->save();
            $audit->record('user.deactivated', $user, $before, ['status' => $user->status]);

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->with('status', __('privacy.deletion_requested'));
        }

        return back()->with('status', __('privacy.request_submitted'));
    }

    private function currentUser(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        return $user;
    }
}
