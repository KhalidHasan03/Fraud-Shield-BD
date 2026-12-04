# Testing Strategy

## 1. Goals

- Prove critical workflows and authorization, not just happy-path HTTP.
- Catch privacy leaks before they ship.
- Keep tests deterministic, fast, and free of real external calls.
- Make every phase releasable with the same quality gate.

## 2. Tooling

| Tool | Version | Purpose |
| --- | --- | --- |
| Pest | 3.8.7 | Test runner and expectations |
| PHPUnit | 11.5.56 | Underlying runner (pinned for Pest 3 compatibility) |
| Larastan | 3.15.0 | Static analysis |
| Laravel Pint | current | Formatting |
| Vite | 7 | Asset build verification |

> Pest 5/4 require PHP 8.3+. This project targets PHP 8.2, so Pest 3 is pinned. See `docs/adr/0003-pest-version-constraint.md`.

## 3. Test layers

```mermaid
flowchart TB
    A[Static analysis and formatting] --> B[Unit tests]
    B --> C[Feature and Livewire tests]
    C --> D[Architecture tests]
    D --> E[Manual accessibility and exploratory checks]
```

### Unit

- Value objects: `PhoneNumber`, `MfsAccount`, references, money bands, hashes.
- Number normalization and masking.
- Status transition rules and derivation of public status.
- Policy logic with mocked users where isolation matters.
- No database unless the behavior is inherently persistence-related.

### Feature

- HTTP endpoints: success, validation, authentication, authorization, rate limits.
- Report submission with idempotency and duplicate handling.
- Evidence upload validation, private storage, signed access, audit.
- Case assignment, notes, closure, and immutability.
- Dispute and correction transitions.
- Panel access for each role and for users with no role.
- Locale switching and Bangla/English rendering.

### Livewire

- Wizard step progression, validation, draft persistence, and submit.
- Search result rendering and empty/error states.
- Notification preference changes.
- Use `Livewire::test()` and assert database state and dispatched events.

### Architecture

- Module classes live under their namespace.
- Controllers do not contain business rules (heuristic: no direct multi-model writes).
- No cross-module model writes outside the owning module.
- No `dd`, `dump`, `ray`, or `var_dump` in application code.
- No secrets or real endpoints in code.

### Manual

- Keyboard-only navigation and screen-reader pass.
- 320px layout and 200% zoom.
- Dark mode contrast.
- Evidence upload on a mid-range Android device.
- Bangla copy review by a native speaker.

## 4. Environments

- Default `phpunit.xml` uses SQLite in-memory for speed.
- **Integration suite** runs against MySQL 8.4 `fraudshield_bd_test` to catch MySQL-specific behavior. Run it in CI and before release.
- Tests never call real email, SMS, MFS, telecom, or law-enforcement APIs.
- Use `Mail::fake()`, `Queue::fake()`, `Storage::fake('evidence')`, and `Http::fake()`.
- Set fixed time with `Carbon::setTestNow()` and reset it in teardown.

## 5. Test data

- Use factories and explicit builders. No production data.
- Synthetic names, numbers, and evidence only.
- Use reserved/example ranges where possible; never use a real person’s number.
- Evidence fixtures are tiny generated images/PDFs, not real documents.
- Seeders for reference data are idempotent and safe to run in tests.
- Clean the database between tests with `RefreshDatabase` or transactions.

## 6. Coverage expectations

Coverage is a guide, not a target to game.

| Area | Expectation |
| --- | --- |
| Value objects and normalization | 95%+ |
| Authorization policies | 100% of actions have allow/deny tests |
| Report and case state machines | All transitions and invalid transitions |
| Evidence access | Allow, deny, audit, signed URL expiry |
| Public privacy rules | Tests assert no PII fields in responses |
| Critical workflows | End-to-end feature coverage |

## 7. Required test cases per phase

### Phase 1 — Foundation

- App boots; `/` renders; `/up` returns 200.
- Locale switch sets session and persists.
- Module providers register and load paths.
- `/staff` and `/admin` redirect guests to login.
- Architecture tests pass.

### Phase 2 — Identity and access

- Registration, verification, login, logout, reset, throttling.
- Role seeding; panel access for each role; denial for no role/suspended.
- Session fixation prevention and password rehash if needed.
- Profile and privacy preference updates.

### Phase 3 — Numbers and content

- Normalize local, international, and MFS formats.
- Invalid numbers rejected with useful errors.
- Public result masks numbers and never returns PII.
- No reports => caution text; reported => reviewed status only.
- Content renders in both locales with disclaimers.
- Search rate limits.

### Phase 4 — Reporting and evidence

- Full wizard, validation, draft autosave, idempotency.
- Guest verification and tracking.
- Evidence type/size rejection; hash stored; private disk; signed URL requires authorization.
- Duplicate detection.
- Reporter cannot access another reporter’s data.
- Audit events recorded.

### Phase 5 — Cases and notifications

- Create/link/assign/close case; invalid transitions rejected.
- Closed case cannot be deleted.
- Evidence access limited to case members.
- Notifications queued after commit; no PII in payloads.
- Preferences respected; critical notices cannot be disabled.

### Phases 6–10 — Scaffolds

- Interfaces exist and are bound to mock implementations.
- Feature flags default off.
- No real external calls in tests.
- Documentation and ADRs updated.

## 8. Writing tests

```php
<?php

use App\Modules\Numbers\ValueObjects\PhoneNumber;

it('normalizes a local bangladeshi number', function (): void {
    $number = PhoneNumber::fromLocal('01712345678');

    expect($number->e164())->toBe('+8801712345678');
});

it('rejects an invalid number', function (): void {
    PhoneNumber::fromLocal('123');
})->throws(InvalidArgumentException::class);
```

Conventions:

- Test names describe behavior, not implementation.
- One behavior per test where practical.
- Use factories with named states.
- Assert authorization denials explicitly.
- Assert audit side effects for privileged actions.
- Avoid testing framework internals.

## 9. Quality gate

Run before every phase completion and in CI:

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
vendor/bin/pest
npm run build
composer audit
npm audit --audit-level=high
```

A phase is not complete until all gates pass and the manual accessibility checklist has been reviewed.

## 10. CI pipeline

1. Checkout, cache Composer/npm.
2. Install PHP dependencies from lockfile.
3. Install Node dependencies from lockfile.
4. Copy `.env.example`, generate key.
5. Run Pint (check), Larastan, Pest.
6. Run MySQL integration suite.
7. Build assets.
8. Run `composer audit` and `npm audit --audit-level=high`.
9. Run automated accessibility route checks and an optional browser accessibility smoke test.
10. Run Trivy filesystem scanning and upload SARIF results; scan container images when a Dockerfile is introduced.

Secrets are never printed. CI uses ephemeral databases and fake credentials.

## 11. Flaky tests and failures

- Treat flaky tests as defects; fix or quarantine with an owner and expiry.
- Do not add sleeps; use time travel and event fakes.
- Random data must use seeded generators or explicit values.
- A failing test blocks merge; do not skip without a linked issue.

## 12. Definition of done for tests

- New behavior has tests.
- Authorization has allow and deny tests.
- Privacy-sensitive responses are asserted to exclude PII.
- Audit events are asserted for privileged actions.
- Tests pass locally and in CI.
- Documentation reflects behavior changes.
