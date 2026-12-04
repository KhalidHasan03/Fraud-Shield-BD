<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Identity\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureTwoFactorChallengeCompleted
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('auth.two_factor_pending', false)) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user instanceof User || ! $user->hasEnabledTwoFactor()) {
            $this->clearChallenge($request);

            return $next($request);
        }

        if ($request->routeIs('two-factor.challenge', 'two-factor.challenge.store', 'logout')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => __('auth.two_factor_required')], 423);
        }

        return redirect()->route('two-factor.challenge');
    }

    public function clearChallenge(Request $request): void
    {
        $request->session()->forget([
            'auth.two_factor_pending',
            'auth.two_factor_user_id',
            'auth.two_factor_remember',
            'auth.two_factor_intended',
        ]);
    }
}
