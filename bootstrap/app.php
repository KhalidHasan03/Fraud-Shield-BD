<?php

use App\Http\Middleware\AuditPartnerRequest;
use App\Http\Middleware\EnsurePartnerApiEnabled;
use App\Http\Middleware\EnsurePartnerClientActive;
use App\Http\Middleware\EnsureTwoFactorChallengeCompleted;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        $middleware->web(append: [
            SetLocale::class,
            EnsureUserIsActive::class,
            EnsureTwoFactorChallengeCompleted::class,
        ]);

        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
            'partner.enabled' => EnsurePartnerApiEnabled::class,
            'partner.active' => EnsurePartnerClientActive::class,
            'audit.partner' => AuditPartnerRequest::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
