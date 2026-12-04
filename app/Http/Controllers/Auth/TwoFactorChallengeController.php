<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureTwoFactorChallengeCompleted;
use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class TwoFactorChallengeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $request->session()->get('auth.two_factor_pending', false)
            || ! $user instanceof User
            || ! $user->hasEnabledTwoFactor()) {
            app(EnsureTwoFactorChallengeCompleted::class)->clearChallenge($request);

            return redirect()->route($user instanceof User ? 'dashboard' : 'login');
        }

        return view('auth.two-factor-challenge');
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:64'],
            'recovery' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $pendingUserId = $request->session()->get('auth.two_factor_user_id');

        if (! $user instanceof User
            || ! $request->session()->get('auth.two_factor_pending', false)
            || (string) $pendingUserId !== (string) $user->getKey()
            || ! $user->hasEnabledTwoFactor()) {
            app(EnsureTwoFactorChallengeCompleted::class)->clearChallenge($request);

            return redirect()->route('login')->withErrors([
                'code' => __('auth.two_factor_expired'),
            ]);
        }

        $key = 'two-factor|'.$user->getKey().'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }

        $provider = AppAuthentication::make();
        $verified = $request->boolean('recovery')
            ? $provider->verifyRecoveryCode((string) $request->input('code'), $user)
            : $provider->verifyCode(
                (string) $request->input('code'),
                $user->getAppAuthenticationSecret(),
                shouldPreventCodeReuse: true,
            );

        if (! $verified) {
            RateLimiter::hit($key, 60);

            $audit->record('user.two_factor_failed', $user);

            throw ValidationException::withMessages([
                'code' => $request->boolean('recovery')
                    ? __('auth.two_factor_recovery_invalid')
                    : __('auth.two_factor_invalid'),
            ]);
        }

        RateLimiter::clear($key);

        $intended = $request->session()->pull('auth.two_factor_intended', route('dashboard'));

        app(EnsureTwoFactorChallengeCompleted::class)->clearChallenge($request);

        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();
        $audit->record('user.logged_in', $user);

        return redirect()->to($intended);
    }
}
