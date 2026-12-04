# ADR 0002: Framework Stack

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

The application needs a mature PHP framework, a fast internal admin/operations UI, interactive public flows without a heavy SPA, and a modern styling pipeline. The team benefits from conventions and a large ecosystem.

## Decision

- **Laravel 12** for the application framework.
- **Filament 5** for staff and admin panels.
- **Livewire 4** for interactive public flows.
- **Tailwind CSS 4.1+** for styling.
- **Alpine.js only via Livewire’s bundled build** to avoid duplicate initialization.
- **Laravel Sanctum** for partner API tokens.
- **spatie/laravel-permission** for roles and permissions.

## Consequences

**Positive**

- Server-rendered pages with minimal JavaScript.
- Filament accelerates internal tooling with authorization hooks.
- Livewire and Alpine cover forms and wizards without a separate SPA.
- Strong Laravel conventions and testing support.

**Negative**

- Filament and Livewire major versions evolve quickly; upgrades need care.
- Livewire requests require CSRF/session handling and careful rate limiting.
- Alpine duplication is a real footgun if added separately.

**Mitigations**

- Lockfiles committed; upgrades tested in staging.
- No separate Alpine import.
- Documented UI conventions and accessibility checks.

## Alternatives considered

- **Inertia + React/Vue:** more frontend complexity than needed.
- **Blade only:** insufficient for multi-step wizards and live validation.
- **Custom admin panel:** slower and riskier than Filament for a small team.
