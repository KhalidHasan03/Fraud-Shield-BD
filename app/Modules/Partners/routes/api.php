<?php

declare(strict_types=1);

use App\Modules\Partners\Http\Controllers\PartnerCaseController;
use App\Modules\Partners\Http\Controllers\PartnerReferralController;
use App\Modules\Partners\Http\Controllers\PartnerReportController;
use App\Modules\Partners\Http\Controllers\PartnerStatsController;
use App\Modules\Partners\Http\Controllers\PartnerWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/partner')
    ->middleware(['api', 'partner.enabled', 'audit.partner', 'auth:sanctum', 'partner.active'])
    ->name('partners.api.')
    ->group(function (): void {
        Route::get('/stats', PartnerStatsController::class)
            ->middleware(['abilities:stats:read', 'throttle:partner-reads'])
            ->name('stats');

        Route::post('/reports', [PartnerReportController::class, 'store'])
            ->middleware(['abilities:reports:write', 'throttle:partner-writes'])
            ->name('reports.store');

        Route::get('/reports/{reference}', [PartnerReportController::class, 'show'])
            ->middleware(['abilities:reports:read', 'throttle:partner-reads'])
            ->name('reports.show');

        Route::get('/cases/{reference}', PartnerCaseController::class)
            ->middleware(['abilities:cases:read', 'throttle:partner-reads'])
            ->name('cases.show');

        Route::post('/referrals/{reference}/responses', PartnerReferralController::class)
            ->middleware(['abilities:referrals:write', 'throttle:partner-writes'])
            ->name('referrals.respond');

        Route::post('/webhooks/test', PartnerWebhookController::class)
            ->middleware(['abilities:webhooks:manage', 'throttle:partner-writes'])
            ->name('webhooks.test');
    });
