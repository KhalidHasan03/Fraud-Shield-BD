<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Identity\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function userWithTwoFactor(): array
{
    $user = User::factory()->create([
        'email' => 'two-factor@example.test',
        'password' => Hash::make('long-enough-password'),
    ]);

    $secret = AppAuthentication::make()->generateSecret();
    $user->saveAppAuthenticationSecret($secret);

    return [$user, $secret];
}

it('challenges users with two-factor enabled before completing login', function (): void {
    [$user, $secret] = userWithTwoFactor();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'long-enough-password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->assertAuthenticatedAs($user);

    $this->get(route('dashboard'))
        ->assertRedirect(route('two-factor.challenge'));

    $code = AppAuthentication::make()->getCurrentCode($user, $secret);

    $this->post(route('two-factor.challenge.store'), ['code' => $code])
        ->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertOk();

    expect($user->fresh()->last_login_at)->not->toBeNull()
        ->and(AuditEvent::query()->where('action', 'user.logged_in')->where('actor_id', $user->getKey())->exists())->toBeTrue();
});

it('rejects invalid authentication codes', function (): void {
    [$user] = userWithTwoFactor();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'long-enough-password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->post(route('two-factor.challenge.store'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->get(route('dashboard'))
        ->assertRedirect(route('two-factor.challenge'));
});

it('accepts a recovery code and consumes it', function (): void {
    [$user, $secret] = userWithTwoFactor();

    $recoveryCodes = AppAuthentication::make()->generateRecoveryCodes();
    AppAuthentication::make()->saveRecoveryCodes($user, $recoveryCodes);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'long-enough-password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->post(route('two-factor.challenge.store'), [
        'code' => $recoveryCodes[0],
        'recovery' => '1',
    ])->assertRedirect(route('dashboard'));

    expect($user->fresh()->getAppAuthenticationRecoveryCodes())->toHaveCount(7);
});

it('prevents reusing an authentication code after relogin', function (): void {
    [$user, $secret] = userWithTwoFactor();

    $code = AppAuthentication::make()->getCurrentCode($user, $secret);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'long-enough-password',
    ]);

    $this->post(route('two-factor.challenge.store'), ['code' => $code])
        ->assertRedirect(route('dashboard'));

    $this->post(route('logout'))->assertRedirect(route('home'));

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'long-enough-password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->post(route('two-factor.challenge.store'), ['code' => $code])
        ->assertSessionHasErrors('code');
});

it('requires privileged panel users to enable two-factor authentication', function (): void {
    $this->seed(AccessSeeder::class);
    config(['security.two_factor.require_for_privileged' => true]);

    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    $this->actingAs($moderator)
        ->get('/staff')
        ->assertRedirect(route('filament.staff.auth.multi-factor-authentication.set-up-required'));

    $moderator->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

    $this->actingAs($moderator->fresh())
        ->get('/staff')
        ->assertOk();
});
