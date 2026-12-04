<?php

declare(strict_types=1);

use App\Modules\Identity\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function domDocument(string $html): DOMDocument
{
    $previous = libxml_use_internal_errors(true);
    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_use_internal_errors($previous);

    return $document;
}

function assertAccessiblePage(string $uri, ?User $user = null, array $session = []): void
{
    $request = $user === null ? test() : test()->actingAs($user);

    if ($session !== []) {
        $request = $request->withSession($session);
    }

    $request = $request->get($uri);
    $request->assertOk();

    $document = domDocument($request->getContent());
    $xpath = new DOMXPath($document);

    expect($document->getElementsByTagName('html')->item(0)?->getAttribute('lang'))->not->toBeEmpty()
        ->and($document->getElementsByTagName('main')->length)->toBe(1)
        ->and($document->getElementsByTagName('h1')->length)->toBe(1);

    foreach (['input', 'select', 'textarea'] as $tag) {
        foreach ($document->getElementsByTagName($tag) as $field) {
            if ($field->getAttribute('type') === 'hidden') {
                continue;
            }

            $id = $field->getAttribute('id');
            $labelled = $xpath->query(sprintf('//label[@for="%s"]', $id))->length > 0
                || $xpath->query('ancestor::label', $field)->length > 0
                || $field->hasAttribute('aria-label');

            expect($labelled)->toBeTrue("{$tag} field must have an accessible label");
        }
    }

    foreach ($document->getElementsByTagName('button') as $button) {
        $named = trim($button->textContent) !== '' || $button->hasAttribute('aria-label');

        expect($named)->toBeTrue('button must have an accessible name');
    }
}

it('uses accessible structure and labels on public pages', function (string $uri): void {
    assertAccessiblePage($uri);
})->with([
    '/',
    '/check',
    '/report',
    '/reports/track',
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password/test-token',
]);

it('uses accessible structure and labels on account pages', function (): void {
    assertAccessiblePage('/profile', User::factory()->create(['email_verified_at' => now()]));
});

it('uses accessible structure and labels on the two-factor challenge', function (): void {
    $user = User::factory()->create();
    $user->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

    assertAccessiblePage('/two-factor/challenge', $user, [
        'auth.two_factor_pending' => true,
        'auth.two_factor_user_id' => $user->getKey(),
    ]);
});

it('provides an error summary linked to invalid fields', function (): void {
    $response = test()->from(route('login'))->post(route('login.store'), []);

    $response->assertRedirect(route('login'));

    $document = domDocument(test()->get(route('login'))->assertOk()->getContent());
    $xpath = new DOMXPath($document);

    expect($xpath->query('//*[@id="form-errors"][@role="alert"]')->length)->toBe(1)
        ->and($xpath->query('//*[@id="email-error"][@role="alert"]')->length)->toBe(1)
        ->and($xpath->query('//a[@href="#email"]')->length)->toBeGreaterThan(0);
});
