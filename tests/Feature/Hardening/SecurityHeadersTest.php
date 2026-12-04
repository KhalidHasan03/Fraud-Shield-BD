<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('adds security headers and a Filament-compatible CSP', function (): void {
    $response = $this->get(route('home'))->assertOk();

    $response->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
        ->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');

    $csp = (string) $response->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self' 'unsafe-inline' 'unsafe-eval'")
        ->toContain('https://fonts.bunny.net')
        ->toContain("connect-src 'self'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("object-src 'none'");

    expect($response->headers->has('X-Powered-By'))->toBeFalse();
});

it('adds HSTS only for secure requests', function (): void {
    $this->get(route('home'))
        ->assertHeaderMissing('Strict-Transport-Security');

    $this->get('https://localhost'.parse_url(route('home'), PHP_URL_PATH))
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});

it('can disable the CSP header by configuration', function (): void {
    config(['security.csp.enabled' => false]);

    $this->get(route('home'))
        ->assertHeaderMissing('Content-Security-Policy');
});
