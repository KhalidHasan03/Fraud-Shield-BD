<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProfileController;
use App\Modules\Content\Http\Controllers\LearnController;
use App\Modules\Evidence\Http\Controllers\EvidenceDownloadController;
use App\Modules\Evidence\Http\Controllers\EvidenceUploadController;
use App\Modules\Numbers\Http\Controllers\NumberLookupController;
use App\Modules\Privacy\Http\Controllers\PrivacyRequestController;
use App\Modules\Reporting\Http\Controllers\ReportAccessController;
use App\Modules\Reporting\Http\Controllers\ReportController;
use App\Modules\Reporting\Http\Controllers\ReportTrackingController;
use App\Modules\Reporting\Http\Controllers\ReportWizardController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/language/{locale}', LanguageController::class)->name('language.switch');

Route::get('/check', [NumberLookupController::class, 'create'])->name('numbers.check');
Route::post('/check', [NumberLookupController::class, 'store'])
    ->middleware('throttle:number-lookup')
    ->name('numbers.lookup');

Route::get('/learn', [LearnController::class, 'index'])->name('content.index');
Route::get('/learn/{slug}', [LearnController::class, 'show'])->name('content.show');

Route::get('/report', [ReportWizardController::class, 'create'])->name('reports.create');
Route::post('/report/step-1', [ReportWizardController::class, 'storeStepOne'])
    ->middleware('throttle:20,1')
    ->name('reports.step1');
Route::get('/report/contact', [ReportWizardController::class, 'contact'])->name('reports.contact');
Route::post('/report/contact', [ReportWizardController::class, 'storeContact'])
    ->middleware('throttle:20,1')
    ->name('reports.contact.store');
Route::get('/report/review', [ReportWizardController::class, 'review'])->name('reports.review');
Route::post('/report/submit', [ReportWizardController::class, 'submit'])
    ->middleware('throttle:10,1')
    ->name('reports.submit');

Route::get('/reports/track', [ReportTrackingController::class, 'create'])->name('reports.track');
Route::post('/reports/track', [ReportTrackingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('reports.track.send');

Route::get('/reports/access/{report}', ReportAccessController::class)
    ->middleware('signed')
    ->name('reports.access');

Route::get('/reports/evidence/{evidence}/download', EvidenceDownloadController::class)
    ->middleware('signed')
    ->name('evidence.download');

Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
Route::post('/reports/{report}/messages', [ReportController::class, 'storeMessage'])
    ->middleware('throttle:20,1')
    ->name('reports.messages.store');
Route::post('/reports/{report}/evidence', EvidenceUploadController::class)
    ->middleware('throttle:10,1')
    ->name('reports.evidence.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/two-factor/challenge', [TwoFactorChallengeController::class, 'create'])
        ->name('two-factor.challenge');
    Route::post('/two-factor/challenge', [TwoFactorChallengeController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('two-factor.challenge.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/email/verify', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/dashboard', DashboardController::class)
        ->middleware('verified')
        ->name('dashboard');

    Route::get('/privacy/export', [PrivacyRequestController::class, 'export'])
        ->middleware('throttle:3,1')
        ->name('privacy.export');
    Route::post('/privacy/requests', [PrivacyRequestController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('privacy.requests.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/account/deactivate', [ProfileController::class, 'deactivate'])->name('account.deactivate');
});
