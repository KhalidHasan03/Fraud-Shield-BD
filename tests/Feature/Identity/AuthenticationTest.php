<?php

declare(strict_types=1);

use App\Modules\Identity\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

it('shows the registration form', function (): void {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee(__('auth.register_title'));
});

it('registers a new active user and authenticates them', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Test Reporter',
        'email' => 'reporter@example.test',
        'password' => 'correct-horse-battery',
        'password_confirmation' => 'correct-horse-battery',
        'locale' => 'bn',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'reporter@example.test')->firstOrFail();

    expect($user->status)->toBe(User::STATUS_ACTIVE)
        ->and($user->locale)->toBe('bn')
        ->and($user->public_id)->not->toBeNull()
        ->and(Hash::check('correct-horse-battery', $user->password))->toBeTrue();
});

it('requires email verification for the dashboard', function (): void {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('verification.notice'));
});

it('renders the dashboard for verified users', function (): void {
    $user = User::factory()->create(['name' => 'Verified Person']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Verified Person');
});

it('logs in with valid credentials and records the login time', function (): void {
    $user = User::factory()->create([
        'email' => 'login@example.test',
        'password' => Hash::make('long-enough-password'),
        'last_login_at' => null,
    ]);

    $this->post(route('login.store'), [
        'email' => 'login@example.test',
        'password' => 'long-enough-password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    expect($user->fresh()->last_login_at)->not->toBeNull();
});

it('rejects invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'login@example.test',
        'password' => Hash::make('long-enough-password'),
    ]);

    $this->post(route('login.store'), [
        'email' => 'login@example.test',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('blocks suspended users from logging in', function (): void {
    User::factory()->suspended()->create([
        'email' => 'suspended@example.test',
        'password' => Hash::make('long-enough-password'),
    ]);

    $this->post(route('login.store'), [
        'email' => 'suspended@example.test',
        'password' => 'long-enough-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out authenticated users', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

it('updates profile and privacy preferences', function (): void {
    Notification::fake();

    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.test',
    ]);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.test',
            'locale' => 'en',
            'timezone' => 'Asia/Dhaka',
            'email_updates' => '1',
            'product_updates' => '0',
            'show_name_publicly' => '1',
        ])
        ->assertRedirect();

    $user->refresh();

    expect($user->name)->toBe('New Name')
        ->and($user->email)->toBe('new@example.test')
        ->and($user->locale)->toBe('en')
        ->and($user->notification_preferences['email_updates'])->toBeTrue()
        ->and($user->notification_preferences['product_updates'])->toBeFalse()
        ->and($user->privacy_settings['show_name_publicly'])->toBeTrue()
        ->and($user->email_verified_at)->toBeNull();

    Notification::assertSentTo($user, VerifyEmail::class);
});

it('deactivates an account after password confirmation', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('long-enough-password'),
    ]);

    $this->actingAs($user)
        ->post(route('account.deactivate'), [
            'password' => 'long-enough-password',
        ])
        ->assertRedirect(route('home'));

    $this->assertGuest();

    expect($user->fresh()->status)->toBe(User::STATUS_DEACTIVATED);
});

it('sends a password reset link without revealing whether the email exists', function (): void {
    Notification::fake();

    $user = User::factory()->create(['email' => 'reset@example.test']);

    $this->post(route('password.email'), ['email' => 'reset@example.test'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);

    $this->post(route('password.email'), ['email' => 'missing@example.test'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');
});

it('resets a password with a valid token', function (): void {
    $user = User::factory()->create([
        'email' => 'reset@example.test',
        'password' => Hash::make('old-enough-password'),
    ]);

    $token = Password::broker()->createToken($user);

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => 'reset@example.test',
        'password' => 'new-enough-password',
        'password_confirmation' => 'new-enough-password',
    ])->assertRedirect(route('login'));

    expect(Hash::check('new-enough-password', $user->fresh()->password))->toBeTrue();
});

it('verifies an email using a signed link', function (): void {
    $user = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->getKey(),
        'hash' => sha1($user->email),
    ]);

    $this->actingAs($user)
        ->get($url)
        ->assertRedirect(route('dashboard'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('verifies an email from a signed link without being logged in', function (): void {
    $user = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->getKey(),
        'hash' => sha1($user->email),
    ]);

    $this->get($url)
        ->assertRedirect(route('login'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('resends the verification email', function (): void {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertSessionHas('status');

    Notification::assertSentTo($user, VerifyEmail::class);
});
