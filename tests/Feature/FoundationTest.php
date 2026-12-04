<?php

declare(strict_types=1);

it('renders the bangla home page by default', function (): void {
    $this->withoutVite();

    $this->get('/')
        ->assertOk()
        ->assertSee('lang="bn"', false)
        ->assertSee(__('ui.brand'))
        ->assertSee(__('ui.hero.trust_note'));
});

it('switches the language and stores it in the session', function (): void {
    $this->get(route('language.switch', 'en'))
        ->assertRedirect()
        ->assertSessionHas('locale', 'en');
});

it('rejects an unsupported language', function (): void {
    $this->get('/language/fr')->assertNotFound();
});

it('exposes a health endpoint', function (): void {
    $this->get('/up')->assertOk();
});

it('redirects guests from the staff panel to login', function (): void {
    $this->get('/staff')->assertRedirectContains('/staff/login');
});

it('redirects guests from the admin panel to login', function (): void {
    $this->get('/admin')->assertRedirectContains('/admin/login');
});
