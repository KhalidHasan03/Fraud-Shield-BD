# Roadmap

## Delivery rules

- Phases 1–8 are **fully implemented and tested**.
- Phases 9–10 are **planned**. Partner and external integrations remain scaffolded and mock-only: real integrations require explicit authorization.
- A phase is complete only when the quality gate, privacy review, and accessibility checklist pass.
- No phase may break previous functionality. Fix errors before starting the next phase.

```mermaid
flowchart LR
    P1[1 Foundation] --> P2[2 Identity and access]
    P2 --> P3[3 Numbers and content]
    P3 --> P4[4 Reporting and evidence]
    P4 --> P5[5 Cases and notifications]
    P5 --> P6[6 Intelligence scaffold]
    P6 --> P7[7 Location scaffold]
    P7 --> P8[8 Partners scaffold]
    P8 --> P9[9 Hardening]
    P9 --> P10[10 Launch readiness]
```

## Phase 1 — Foundation

**Status:** Complete — quality gate passed.

Deliverables:

- Laravel 12 application with MySQL 8.4 configuration.
- Modular monolith skeleton and base module provider.
- Filament 5 staff and admin panels.
- Spatie permissions and Sanctum installed and migrated.
- Tailwind 4 + Livewire 4 public layout with Bangla/English switching and dark mode.
- Base landing page with safety messaging.
- Pest, Larastan, Pint, CI.
- Full documentation set and ADRs.

Acceptance:

- `php artisan about` and `/up` succeed.
- `/` renders in Bangla; language switch persists.
- `/staff` and `/admin` redirect guests to login.
- Module providers load without errors.
- Pint, Larastan, Pest, and asset build pass.
- No secrets committed; `.env.example` is complete.

## Phase 2 — Identity and access

**Status:** Complete — quality gate passed.

Deliverables:

- Public registration, login, verification, password reset, logout.
- Profile, locale, and privacy preferences.
- Roles and permissions seeded idempotently.
- Panel access by role; suspended/deactivated denial.
- Organizations, memberships, and onboarding approval.
- Audit events for role and access changes.
- Tests for every role and forbidden path.

Acceptance:

- Users can register, verify, log in, reset, and deactivate.
- Staff roles are admin-assigned only.
- Public users cannot access staff/admin panels.
- Auditors are read-only; administrators cannot silently reveal evidence.
- Identity and RBAC tests pass.

## Phase 3 — Numbers and content

**Status:** Complete — quality gate passed.

Deliverables:

- Phone/MFS normalization and masking.
- Number lookup with reviewed status and report bands.
- Rate limiting and abuse protection.
- Number timeline for staff.
- Bilingual content, categories, publishing workflow.
- Victim assistance and scam guides.
- Privacy tests asserting no PII in public responses.

Acceptance:

- Valid BD formats normalize correctly; invalid formats fail clearly.
- “No reports” never implies safety.
- Public results never expose reporter data or exact counts.
- Search is rate-limited.
- Bangla and English content render correctly.

## Phase 4 — Reporting and evidence

**Status:** Complete — quality gate passed.

Deliverables:

- Multi-step report wizard with drafts and idempotency.
- Guest reporting with verified contact.
- Private evidence upload, hashing, validation, signed access.
- Moderation triage, info requests, duplicates.
- Reporter tracking and messages.
- Audit for submission, evidence, and moderation.

Acceptance:

- End-to-end report submission returns a reference.
- Duplicate submissions are prevented.
- Evidence is private and access is authorized and audited.
- Reporters cannot access each other’s data.
- Moderation queue works with allow/deny tests.

## Phase 5 — Cases and notifications

**Status:** Complete — quality gate passed.

Deliverables:

- Case creation, linking, assignment, notes, tasks, timeline.
- Outcomes, closure, immutability, and archiving.
- In-app and email notifications with preferences.
- Mock SMS/telecom channel (disabled).
- Case/report status integration and public status updates.

Acceptance:

- Cases can be opened, assigned, investigated, and closed.
- Invalid transitions are rejected.
- Closed cases cannot be deleted.
- Notifications are queued after commit and contain no PII.
- Number status changes require review and reason.

## Phase 6 — Intelligence scaffold

**Status:** Complete — quality gate passed.

Deliverables:

- Rule interface, risk-signal model, and mock rules.
- Analyst review queue.
- Explainability fields and audit.
- Aggregate reporting with small-cell suppression.
- Feature flag off by default.

Acceptance:

- Signals are never published automatically.
- Analysts can confirm/dismiss with reasons.
- No ML or external data source is required.
- Tests cover rule evaluation and suppression.

## Phase 7 — Location scaffold

**Status:** Complete — quality gate passed.

Deliverables:

- Division/district/upazila reference tables and seeders.
- Coarse location capture and privacy-reduced aggregates.
- No GPS or precise tracking.
- Feature flag off by default.

Acceptance:

- Reference data is consistent and bilingual.
- Public views never expose precise locations.
- Tests cover coarsening and aggregate suppression.

## Phase 8 — Partners scaffold

**Status:** Complete — quality gate passed.

Deliverables:

- Partner clients, scopes, token lifecycle, rate limits.
- Signed webhooks with replay protection.
- Mock adapters for MFS, telecom, bank, and law enforcement.
- Referral workflow and partner request audit.
- Authorization records required to enable real endpoints.

Acceptance:

- All partner endpoints are scoped and audited.
- Webhooks verify signatures and timestamps.
- Mock adapters are deterministic; no real calls in tests.
- Real integrations are disabled by default.

## Phase 9 — Hardening

**Status:** Implementation complete; staging operational drills and manual accessibility sign-off pending.

Deliverables:

- ✅ 2FA for privileged roles (`AppAuthentication`, recovery codes, web challenge, forced panel MFA).
- ✅ CSP and security header audit with Filament/Livewire-compatible policy.
- ✅ Performance tuning and query review, including composite indexes for search, audit, and retention paths.
- ✅ Accessibility audit and fixes, including labelled forms, error summaries, focus indicators, and automated route checks.
- ✅ Backup/restore drills with documented RTO/RPO and quarterly rehearsal steps.
- ✅ Dependency and filesystem/container scanning in CI (`npm audit`, `composer audit`, Trivy SARIF upload).
- ✅ Privacy rights workflows (export, correction, deletion) with legal-hold checks and scheduled cooling-period anonymization.
- ✅ Incident response rehearsal runbook.

Implementation notes:

- `privacy:anonymize-due` runs daily at 02:30, skips legal holds, anonymizes deactivated accounts after the configured cooling period, and completes linked deletion requests.
- Deletion requests immediately deactivate the account; staff can reverse during the cooling period if policy allows.

Acceptance:

- WCAG 2.2 AA issues resolved for public flows.
- CSP works with Filament and Livewire.
- Restore drill meets documented RTO/RPO.
- No high/critical dependency vulnerabilities.
- Privacy requests are fulfilled within SLA.

## Phase 10 — Launch readiness

**Status:** Planned.

Deliverables:

- Production infrastructure and secrets management.
- Monitoring, alerting, and on-call runbooks.
- Legal review of terms, privacy notice, and public wording.
- Partner agreements and authorization records.
- Content and support readiness.
- Launch checklist and rollback plan.

Acceptance:

- Staging UAT signed off.
- Production smoke tests pass.
- Legal and privacy approvals recorded.
- Support and moderation staff trained.
- Incident and rollback plans tested.
- No real external integration without written authorization.

## Cross-phase quality gate

Every phase must pass:

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
vendor/bin/pest
npm run build
composer audit
```

Plus:

- Authorization allow/deny tests.
- Privacy assertions for public responses.
- Audit assertions for privileged actions.
- Manual accessibility checklist.
- Documentation and ADR updates.
