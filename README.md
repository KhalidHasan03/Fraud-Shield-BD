# FraudShield BD

**Check. Report. Protect.**  
A Bangladesh-focused fraud prevention, reporting, intelligence, and victim-assistance platform.

> **Project status:** Phase 8 complete — Partners scaffold. The modular monolith, authentication panels, RBAC, organizations, privacy-safe number lookup, bilingual guides, guest and authenticated reporting, private evidence, moderation, reporter tracking, case workflows, privacy-safe notifications, explainable mock risk rules, analyst review, coarse location capture, division-level aggregate suppression, scoped partner API tokens, idempotent partner writes, signed webhooks, and deterministic mock adapters are in place and tested. FraudShield BD does not accuse individuals; a report is an allegation that requires review.

---

## What FraudShield BD does

FraudShield BD helps people in Bangladesh make safer decisions before sending money, report fraud with usable evidence, and track what happens next. It also gives authorized investigators and partners a structured, privacy-preserving way to review reports and identify patterns.

- **Number intelligence** — check whether a phone, bKash, or Nagad number has reviewed fraud reports, with clear status labels.
- **Guided reporting** — submit an incident step by step and receive a unique complaint reference.
- **Private evidence** — upload screenshots, receipts, and transaction records to private storage with integrity hashes.
- **Case tracking** — follow progress through simple, localized updates.
- **Victim assistance** — practical, Bangla-first guidance on what to do immediately after a scam.
- **Pattern analysis** — detect repeated numbers, accounts, and modus operandi without automated accusations.
- **Partner workflows** — mock-first integrations for MFS, telecom, bank, NGO, and law-enforcement partners.

## Safety and privacy principles

1. **A report is not a verdict.** Public statuses distinguish unverified reports, review, verification, and disputes.
2. **No public PII.** Account holder names, NIDs, addresses, and raw evidence are never published.
3. **Data minimization.** Collect only what is needed to review a report or support a victim.
4. **Private by default.** Evidence lives on a private disk and is served through short-lived signed URLs.
5. **Human review.** Automated rules can prioritize work; they never publish accusations.
6. **Least privilege.** Staff access is role-based and audited.
7. **Mock external integrations.** No real telecom, MFS, or law-enforcement API is called in development.
8. **Correction and dispute.** People can challenge inaccurate information and request correction.

## Technology stack

| Layer | Choice |
| --- | --- |
| Language | PHP 8.2+ |
| Framework | Laravel 12 |
| Admin & operations UI | Filament 5 |
| Interactive UI | Livewire 4 + Alpine.js (bundled with Livewire) |
| Styling | Tailwind CSS 4.1+ |
| Database | MySQL 8.4 LTS |
| Authentication | Laravel session auth + Sanctum for partner APIs |
| Authorization | spatie/laravel-permission |
| Static analysis | Larastan |
| Formatting | Laravel Pint |
| Tests | Pest 3.8.7 + PHPUnit 11.5.56 (PHP 8.2 constraint) |
| Build | Vite 7 + Node 22 |

> Pest 5 and Pest 4 require PHP 8.3+. This project runs on PHP 8.2, so Pest 3 is pinned. See `docs/adr/0003-pest-version-constraint.md`.

## Architecture at a glance

FraudShield BD is a **modular monolith**. Each business capability owns its models, migrations, actions, policies, HTTP layer, and Filament resources under `app/Modules/<Module>`. Modules may depend on `Core` and on explicit contracts, but must not reach into another module's internals.

```mermaid
flowchart TB
    Web[Public web] --> Core
    Staff[Staff and admin panels] --> Core
    API[Partner API] --> Core
    Core[Core: shared kernel, layout, audit] --> Identity
    Core --> Reporting
    Core --> Cases
    Reporting --> Evidence
    Reporting --> Numbers
    Cases --> Reporting
    Cases --> Evidence
    Cases --> Notifications
    Intelligence --> Numbers
    Intelligence --> Reporting
    Partners --> Numbers
    Partners --> Cases
    Organizations --> Identity
```

Modules: `Core`, `Identity`, `Access`, `Organizations`, `Numbers`, `Reporting`, `Evidence`, `Cases`, `Intelligence`, `Location`, `Notifications`, `Partners`, `Audit`, `Content`.

## Quick start

### Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`
- Composer 2
- Node.js 22+ and npm
- MySQL 8.0+ (8.4 LTS recommended)

### Install

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure `.env` for your database. The committed example uses port `3306`; a local MySQL 8.4 instance may run on another port.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fraudshield_bd
DB_USERNAME=fraudshield
DB_PASSWORD=
```

Create the databases and run migrations:

```sql
CREATE DATABASE fraudshield_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE fraudshield_bd_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Staff and admin panels are available at `/staff` and `/admin`.

### Local admin account

Seed roles and permissions, then create a local super administrator:

```bash
php artisan migrate
php artisan db:seed
php artisan app:create-admin
```

The command prompts for name, email, and password. Use a unique password and do not reuse demo credentials outside local development. Public registration never grants staff roles; roles are assigned by an administrator.

## Quality commands

```bash
composer lint        # Laravel Pint (check)
composer test        # Pest
composer analyse     # Larastan
npm run build        # Vite production build
```

If a command is not defined yet, run the underlying tool directly: `vendor/bin/pint --test`, `vendor/bin/pest`, `vendor/bin/phpstan analyse`.

## Documentation

| Document | Purpose |
| --- | --- |
| [Project overview](docs/PROJECT_OVERVIEW.md) | Problem, users, scope, principles |
| [Product requirements](docs/PRODUCT_REQUIREMENTS.md) | Personas, journeys, functional requirements |
| [Architecture](docs/ARCHITECTURE.md) | Module boundaries, request flow, conventions |
| [Domain model](docs/DOMAIN_MODEL.md) | Entities, relationships, state machines |
| [Database design](docs/DATABASE_DESIGN.md) | Tables, keys, indexes, retention |
| [Security and privacy](docs/SECURITY_PRIVACY.md) | Threat model, controls, PII handling |
| [API design](docs/API_DESIGN.md) | Public and partner APIs, scopes, webhooks |
| [UI/UX design](docs/UI_UX_DESIGN.md) | Design system, accessibility, flows |
| [Workflows](docs/WORKFLOWS.md) | Reporting, moderation, cases, disputes |
| [RBAC](docs/RBAC.md) | Roles, permissions, panel access |
| [Testing strategy](docs/TESTING_STRATEGY.md) | Test layers, fixtures, quality gates |
| [Deployment and operations](docs/DEPLOYMENT_OPERATIONS.md) | Environments, backups, monitoring |
| [Roadmap](docs/ROADMAP.md) | Phases 1–10 and acceptance criteria |
| [Data governance](docs/DATA_GOVERNANCE.md) | Classification, retention, rights, breach response |
| [Decisions](docs/DECISIONS.md) | Architecture decision index |
| [ADRs](docs/adr/) | Individual decision records |

## Roadmap

- **Phases 1–8:** fully implemented and tested.
- **Phase 9:** next — hardening.
- **Phases 9–10:** planned. Partner and external integrations remain mock-only until written authorization and security review are complete.

See [docs/ROADMAP.md](docs/ROADMAP.md) for details.

## License

Proprietary. All rights reserved. Do not redistribute without written permission.
