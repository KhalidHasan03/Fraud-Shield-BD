# Architecture

## 1. Style: modular monolith

FraudShield BD is a **modular monolith** on Laravel 12. A single deployable application is split into explicit business modules with their own models, migrations, actions, HTTP layer, policies, and Filament resources. This keeps transactions and authorization simple while preventing the “everything in `app/Models`” failure mode.

Modules may share the **Core** kernel and communicate through **contracts, domain events, and read-only queries**. Cross-module writes go through the owning module’s action or service.

```mermaid
flowchart TD
    subgraph Interfaces
        Public[Public Blade + Livewire]
        Staff[Filament staff panel]
        Admin[Filament admin panel]
        API[Sanctum partner API]
    end

    subgraph Core
        Kernel[Shared kernel, layout, base policies, audit]
    end

    subgraph Identity and access
        ID[Identity]
        AC[Access]
        OR[Organizations]
    end

    subgraph Fraud domain
        NU[Numbers]
        RE[Reporting]
        EV[Evidence]
        CA[Cases]
        DI[Disputes]
    end

    subgraph Support
        IN[Intelligence]
        LO[Location]
        NO[Notifications]
        PA[Partners]
        CO[Content]
        AU[Audit]
    end

    Interfaces --> Kernel
    Kernel --> ID
    Kernel --> RE
    Kernel --> CA
    RE --> EV
    RE --> NU
    CA --> RE
    CA --> EV
    CA --> NO
    IN --> NU
    IN --> RE
    PA --> NU
    PA --> CA
    OR --> ID
    AU --> Kernel
```

## 2. Module responsibilities

| Module | Owns | Must not own |
| --- | --- | --- |
| **Core** | Shared kernel, base layout, base module provider, common value objects, health, audit hooks | Fraud-specific business rules |
| **Identity** | Users, credentials, sessions, verification, privacy preferences | Roles/permissions definitions |
| **Access** | Roles, permissions, panel access rules, policy registration | User profile data |
| **Organizations** | Organizations, memberships, partner onboarding | API tokens and report data |
| **Numbers** | Canonical numbers, aliases, number status, number timeline | Report content |
| **Reporting** | Reports, draft, submission, status, reporter communication | Evidence bytes, case decisions |
| **Evidence** | Evidence metadata, storage, hashing, access grants, retention | Report narrative |
| **Cases** | Cases, assignments, notes, tasks, timeline, outcomes | Report originals |
| **Intelligence** | Risk signals, pattern rules, aggregate analytics | Public status decisions |
| **Location** | Bangladesh reference data, coarse location mapping | Device tracking |
| **Notifications** | In-app/email delivery, preferences, templates | Business state decisions |
| **Partners** | Partner clients, scopes, webhooks, mock adapters | Organization identity |
| **Audit** | Append-only audit events, access logs, exports | Operational data ownership |
| **Content** | Articles, FAQs, guides, publishing workflow | User-generated reports |

## 3. Directory layout

```text
app/
  Modules/
    Core/
      Providers/ModuleServiceProvider.php
      Providers/CoreServiceProvider.php
    Identity/
      Actions/
      Contracts/
      Database/Migrations/
      Database/Factories/
      Database/Seeders/
      Events/
      Filament/Resources/
      Http/Controllers/
      Http/Requests/
      Models/
      Policies/
      Providers/IdentityServiceProvider.php
      routes/web.php
      routes/api.php
    ...
  Providers/Filament/AdminPanelProvider.php
  Providers/Filament/StaffPanelProvider.php
config/
  modules.php
  localization.php
database/
  migrations/            # framework and shared tables only
docs/
  adr/
resources/
  css/app.css
  js/app.js
  views/components/layouts/app.blade.php
tests/
  Feature/
  Unit/
  Support/
```

Module service providers extend `App\Modules\Core\Providers\ModuleServiceProvider`, which automatically loads:

- `app/Modules/<Module>/database/migrations`
- `app/Modules/<Module>/routes/web.php` and `api.php`
- `app/Modules/<Module>/resources/views` as `<module>::`
- `app/Modules/<Module>/lang` as `<module>::`
- `app/Modules/<Module>/config.php` as `module_<module>`

Modules are registered in `config/modules.php` and `bootstrap/providers.php`.

## 4. Request lifecycle

```mermaid
sequenceDiagram
    participant U as User
    participant R as Route
    participant M as Middleware
    participant C as Controller / Livewire
    participant A as Module Action
    participant DB as MySQL
    participant E as Events
    participant AU as Audit

    U->>R: HTTP request
    R->>M: SetLocale, auth, throttle, CSRF
    M->>C: Authorized request
    C->>A: Validate + authorize + call action
    A->>DB: Transaction
    A->>E: Dispatch domain event after commit
    E->>AU: Record audit event
    A-->>C: Result / DTO
    C-->>U: Blade, Livewire, JSON
```

Rules:

- Controllers and Livewire components **validate, authorize, delegate, and respond**. They do not contain business rules.
- Every state change goes through a module **Action** (for example `SubmitReport`, `OpenCase`, `VerifyNumber`).
- Actions own transactions. Domain events dispatch after commit.
- Policies enforce permissions; actions re-check critical invariants.
- Responses never leak stack traces or sensitive data in production.

## 5. Boundary rules

1. **No cross-module model writes.** Use the owning module’s action.
2. **Cross-module reads** use a contract, a query object, or an explicit read model. Avoid deep relationship chains across modules.
3. **Foreign keys are allowed** for integrity, but Eloquent relationships across modules should be one-directional and read-only.
4. **No service provider side effects** beyond registration and loading.
5. **No business logic in Blade.** Use view models or computed properties.
6. **No duplicate Alpine.** Alpine ships with Livewire; do not import it again.
7. **No public evidence URLs.** Use signed, authorized routes.
8. **No real external integrations** without an authorization record and explicit configuration flag.

## 6. Domain events

| Event | Emitted by | Consumers |
| --- | --- | --- |
| `ReportSubmitted` | Reporting | Audit, Notifications, Intelligence |
| `ReportStatusChanged` | Reporting | Audit, Notifications |
| `EvidenceUploaded` | Evidence | Audit, Reporting |
| `EvidenceAccessed` | Evidence | Audit |
| `NumberStatusChanged` | Numbers | Audit, Notifications, Intelligence |
| `CaseOpened` | Cases | Audit, Notifications |
| `CaseAssigned` | Cases | Audit, Notifications |
| `CaseClosed` | Cases | Audit, Notifications |
| `DisputeRaised` | Reporting/Disputes | Audit, Notifications |
| `PartnerRequestReceived` | Partners | Audit, Notifications |

Events must be safe to replay and must not contain raw evidence or unnecessary PII. Queued listeners run after commit.

## 7. Transactions and consistency

- Submission, status change, case closure, evidence attachment, and partner request handling run in a database transaction.
- File writes happen before the metadata commit and are compensated on failure; orphaned files are cleaned by a scheduled job.
- Use row locks for status transitions that can race (for example two moderators deciding the same report).
- Enforce uniqueness at the database level: canonical number, idempotency key, complaint reference, evidence hash per report.
- Emit notifications after commit to avoid notifying about rolled-back work.

## 8. Authentication and panels

- Public users authenticate with Laravel session auth (email + password, verification, reset).
- Partner APIs use Laravel Sanctum tokens with scopes and rate limits.
- Internal users use two Filament panels:
  - `/staff` — operations for moderators, investigators, analysts, evidence officers, support.
  - `/admin` — administration for super admins and system admins.
- Panel access is determined by role-aware policies implemented in Phase 2. A user without an authorized role cannot access either panel.
- Privileged actions are audited with actor, target, IP, user agent, and reason where applicable.

## 9. Frontend architecture

- **Public web:** Blade layouts + Livewire 4 components for interactive flows (search, report wizard, tracking). Tailwind 4 design tokens in `resources/css/app.css`.
- **Internal UI:** Filament 5 resources and pages, with module discovery from `app/Modules/<Module>/Filament`.
- **JavaScript:** minimal; Alpine is provided by Livewire. Vite builds `resources/css/app.css` and `resources/js/app.js`.
- **Design:** navy/teal identity, Bangla-first typography, light/dark themes, WCAG 2.2 AA targets, 44px touch targets.
- **Performance:** server-rendered pages, deferred Livewire components, image dimensions, lazy loading, no heavy client state library.

## 10. Data and storage

- MySQL 8.4 LTS, `utf8mb4`, UTC timestamps, `Asia/Dhaka` presentation.
- Internal primary keys are `bigint` auto-increment IDs. Public references use ULIDs or formatted references.
- Evidence is stored on a private disk (`EVIDENCE_DISK`) with SHA-256 hashes and signed URL access.
- Caches: database for local development, Redis in production if available. Config, route, and view caching in production.
- Queues: database locally, Redis in production. Jobs for notifications, evidence post-processing, exports, and retention.

## 11. Error handling and observability

- Production errors return safe messages with a correlation ID; details go to logs.
- Logs are structured JSON in production and redact tokens, passwords, and evidence URLs.
- Health endpoint: `/up`.
- Metrics to watch: report submissions, moderation queue depth, lookup latency, evidence upload failures, notification failures, authorization denials, 5xx rate.
- Audit events are append-only and queryable by authorized auditors.

## 12. Testing and quality gates

- Pest 3.8.7 with PHPUnit 11.5.56 (PHP 8.2 constraint).
- Unit tests for value objects, normalization, status derivation, and policies.
- Feature tests for HTTP flows, Livewire components, authorization, and database behavior.
- Architecture tests for module boundaries and naming.
- CI: Pint, Larastan, Pest, Vite build, dependency audit.
- No test may call a real external service.

## 13. Deployment topology

```mermaid
flowchart LR
    CDN[CDN / TLS] --> NG[Nginx]
    NG --> PHP[PHP-FPM web]
    PHP --> DB[(MySQL 8.4)]
    PHP --> Q[(Queue)]
    Q --> WK[Worker]
    PHP --> S3[(Private object storage)]
    WK --> S3
    PHP --> MAIL[Email provider]
    SCH[Scheduler] --> PHP
```

See [DEPLOYMENT_OPERATIONS.md](DEPLOYMENT_OPERATIONS.md) for details.

## 14. Conventions

- `declare(strict_types=1);` in application PHP files.
- PSR-12 via Pint; typed properties and return types.
- Actions named as verbs (`SubmitReport`, `OpenCase`), one public `execute`/`handle` method.
- Permissions named `module.action` (for example `reports.review`, `cases.assign`).
- Migrations use descriptive names and include indexes for lookup paths.
- Every new module ships with tests and documentation updates.
- No comments unless they explain non-obvious decisions; prefer clear names.
