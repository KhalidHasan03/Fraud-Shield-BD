<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Services\NotificationPreferenceService;
use App\Modules\Privacy\Models\PrivacyRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class ProfileController extends Controller
{
    public function edit(Request $request, NotificationPreferenceService $preferenceService): View
    {
        $user = $this->currentUser($request);

        return view('profile.edit', [
            'user' => $user,
            'preferences' => $preferenceService->preferencesFor($user),
            'privacyRequests' => PrivacyRequest::query()
                ->where('user_id', $user->getKey())
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        AuditLogger $audit,
        NotificationPreferenceService $preferenceService,
    ): RedirectResponse {
        $user = $this->currentUser($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'locale' => ['required', 'in:bn,en'],
            'timezone' => ['required', 'timezone'],
            'email_updates' => ['nullable', 'boolean'],
            'product_updates' => ['nullable', 'boolean'],
            'notify_report_updates_in_app' => ['nullable', 'boolean'],
            'notify_report_updates_mail' => ['nullable', 'boolean'],
            'notify_case_updates_in_app' => ['nullable', 'boolean'],
            'notify_case_updates_mail' => ['nullable', 'boolean'],
            'show_name_publicly' => ['nullable', 'boolean'],
        ]);

        $before = [
            'name' => $user->name,
            'email' => $user->email,
            'locale' => $user->locale,
            'timezone' => $user->timezone,
        ];

        $emailChanged = Str::lower($data['email']) !== $user->email;

        $user->fill([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'locale' => $data['locale'],
            'timezone' => $data['timezone'],
            'notification_preferences' => [
                'email_updates' => $request->boolean('email_updates'),
                'product_updates' => $request->boolean('product_updates'),
            ],
            'privacy_settings' => [
                'show_name_publicly' => $request->boolean('show_name_publicly'),
            ],
        ]);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        $preferenceService->updateFromProfile($user, $data);

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        $audit->record('user.profile_updated', $user, $before, [
            'name' => $user->name,
            'email' => $user->email,
            'locale' => $user->locale,
            'timezone' => $user->timezone,
        ]);

        return back()->with('status', __('auth.saved'));
    }

    public function deactivate(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $this->currentUser($request);
        $before = ['status' => $user->status];
        $user->status = User::STATUS_DEACTIVATED;
        $user->save();

        $audit->record('user.deactivated', $user, $before, ['status' => $user->status]);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __('auth.deactivated'));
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
