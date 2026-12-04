# Domain Model

## 1. Bounded contexts

| Context | Aggregate roots | Purpose |
| --- | --- | --- |
| Identity | `User` | Accounts, verification, preferences |
| Access | `Role`, `Permission` | Authorization policy |
| Organizations | `Organization` | Partner and institutional identity |
| Numbers | `Number` | Canonical subject numbers and public status |
| Reporting | `Report`, `Dispute` | Allegations, evidence links, reporter communication |
| Evidence | `Evidence` | Private files and integrity metadata |
| Cases | `Case` | Investigation, assignment, timeline, outcome |
| Intelligence | `RiskSignal` | Explainable pattern signals |
| Location | `Location` | Bangladesh administrative reference |
| Notifications | `Notification` | Delivery and preferences |
| Partners | `PartnerClient` | Scoped API access and webhooks |
| Content | `Article` | Bangla/English guidance |
| Audit | `AuditEvent` | Append-only accountability |

## 2. Core entities

### User

- Internal `id`, public `public_id` (ULID).
- Name, email (unique, case-insensitive), password hash, email verified timestamp.
- Locale (`bn`/`en`), timezone, status (`active`, `suspended`, `deactivated`).
- Roles via spatie/laravel-permission; staff roles are assigned by admins.
- Privacy preferences: notification channels, contact visibility.
- Never stores raw NID images or MFS PINs.

### Organization

- Type: `mfs`, `telecom`, `bank`, `law_enforcement`, `ngo`, `government`, `other`.
- Status: `pending`, `verified`, `suspended`, `archived`.
- Verification metadata, agreement reference, primary contact.
- Members with organization roles (`org_admin`, `org_member`, `org_analyst`).
- Scoped partner access is granted only after approval.

### Number

- Canonical E.164 form for BD numbers, plus normalized MFS form.
- Type: `mobile`, `mfs`, `landline`, `unknown`.
- Operator/network when known (reference data only; no live lookup).
- Alias table for country-code and formatting variants.
- Status: `unreviewed`, `reported`, `under_review`, `verified`, `disputed`, `cleared`.
- `public_status_updated_at`, `status_reason` (internal), `last_reviewed_at`.
- One row per canonical number; unique index on `canonical`.

### Report

- Public reference `FS-R-YYYY-XXXXXX` (unique).
- Reporter: authenticated user or verified guest contact.
- Incident fields: type, occurred at, channel, amount band, division/district (optional), description.
- Status: `draft`, `submitted`, `triage`, `needs_info`, `under_review`, `verified`, `rejected`, `duplicate`, `withdrawn`.
- Visibility: `private` (default), `summary_public` (only after review).
- Idempotency key unique per reporter.
- Relations: subjects (numbers/accounts), evidence, case links, status history, messages.
- Never exposes other reporters’ identities.

### Evidence

- Owner report or case, uploader, original filename, MIME, size, SHA-256.
- Storage disk and private path; thumbnail path if generated.
- Status: `pending`, `stored`, `quarantined`, `rejected`, `deleted`.
- Access grants are explicit and time-bound; every access is audited.
- Retention deadline and legal-hold flag.
- No public URL ever stored.

### Case

> **Implementation note:** The Eloquent model is `CaseRecord` because `Case` is reserved in PHP. See [ADR 0009](adr/0009-case-record-model-name.md).

- Public reference `FS-C-YYYY-XXXXXX`.
- Status: `open`, `triaged`, `investigating`, `pending_partner`, `resolved`, `closed`, `archived`.
- Priority: `low`, `normal`, `high`, `critical`.
- Lead investigator, collaborators, linked reports, subjects, evidence, referrals.
- Timeline entries, internal notes, tasks, outcome, closure reason.
- Closed cases are immutable except for controlled annotations.

### Dispute

- Raised by a subject, representative, or staff on behalf of a subject.
- Status: `open`, `investigating`, `upheld`, `partially_upheld`, `rejected`, `withdrawn`.
- Requires identity/authority verification and a reason.
- Can trigger number status correction and public note update.

### RiskSignal

- Rule key, subject, score/severity, explanation, evidence links.
- Status: `new`, `reviewing`, `confirmed`, `dismissed`.
- Rules implement the `RiskRule` contract and are registered through `RuleRegistry`.
- Evaluation is off by default, deterministic, and audited; no ML or external data source is required.
- Never publishes automatically; an analyst with `intelligence.review` confirms or dismisses with a reason.
- Aggregate reporting suppresses groups below the configured minimum size.

### PartnerClient

- Belongs to an organization; hashed token, scopes, rate limit, status.
- Webhook endpoint, secret, retry policy, last delivery.
- Requests and responses are audited without storing secrets.

### Article

- Slug, locale, title, summary, body, status (`draft`, `review`, `published`, `archived`).
- Author, reviewer, published timestamp, SEO metadata, version history.

### AuditEvent

- Actor (user/system), action, target type/id, before/after redacted snapshots, IP, user agent, correlation ID.
- Append-only. No update or delete through application code.

## 3. Relationships

```mermaid
erDiagram
    USER ||--o{ REPORT : submits
    USER }o--o{ ROLE : has
    ORGANIZATION ||--o{ ORGANIZATION_MEMBER : has
    USER ||--o{ ORGANIZATION_MEMBER : joins
    REPORT }o--o{ NUMBER : references
    REPORT ||--o{ EVIDENCE : contains
    REPORT ||--o{ REPORT_STATUS_HISTORY : records
    REPORT }o--o{ CASE : linked
    CASE ||--o{ CASE_NOTE : has
    CASE ||--o{ CASE_TIMELINE : has
    CASE ||--o{ CASE_TASK : has
    CASE ||--o{ EVIDENCE : contains
    CASE }o--o{ USER : assigns
    NUMBER ||--o{ NUMBER_ALIAS : has
    NUMBER ||--o{ NUMBER_STATUS_HISTORY : records
    NUMBER ||--o{ RISK_SIGNAL : receives
    DISPUTE }o--|| NUMBER : challenges
    DISPUTE }o--|| REPORT : challenges
    PARTNER_CLIENT }o--|| ORGANIZATION : belongs_to
    ARTICLE }o--|| USER : authored_by
    AUDIT_EVENT }o--|| USER : actor
```

## 4. State machines

### Report

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> submitted: submit
    submitted --> triage: accept
    submitted --> duplicate: merge
    triage --> needs_info: request clarification
    needs_info --> triage: reporter responds
    triage --> under_review: begin review
    under_review --> verified: evidence and review support
    under_review --> rejected: insufficient or false
    under_review --> duplicate: link to existing
    verified --> withdrawn: reporter withdraws before publication
    rejected --> [*]
    duplicate --> [*]
    withdrawn --> [*]
```

### Number status

```mermaid
stateDiagram-v2
    [*] --> unreviewed
    unreviewed --> reported: first reviewed report
    reported --> under_review: investigation opens
    under_review --> verified: pattern verified
    under_review --> cleared: reports not substantiated
    verified --> disputed: credible challenge
    reported --> disputed: credible challenge
    disputed --> verified: challenge rejected
    disputed --> cleared: challenge upheld
    verified --> under_review: new material evidence
    cleared --> reported: new reviewed reports
```

Rules:

- Only `verified` may be described as a “verified incident”.
- `reported` means “reviewed reports exist and are not yet verified”.
- `cleared` means the available evidence did not substantiate the reports; it is not a guarantee of safety.
- Status changes always require an actor, reason, and audit event.

### Case

```mermaid
stateDiagram-v2
    [*] --> open
    open --> triaged: triage complete
    triaged --> investigating: assigned
    investigating --> pending_partner: referral sent
    pending_partner --> investigating: partner responds
    investigating --> resolved: outcome recorded
    resolved --> closed: review complete
    investigating --> closed: insufficient evidence
    closed --> archived: retention
    archived --> [*]
```

### Evidence

```mermaid
stateDiagram-v2
    [*] --> pending
    pending --> stored: validated and hashed
    pending --> rejected: invalid type or size
    pending --> quarantined: scan unavailable or suspicious
    quarantined --> stored: cleared by officer
    quarantined --> rejected: confirmed unsafe
    stored --> deleted: retention or legal deletion
    deleted --> [*]
```

## 5. Value objects

| Value object | Invariants |
| --- | --- |
| `PhoneNumber` | Normalizes BD formats; rejects invalid length/prefix; stores E.164. |
| `MfsAccount` | Normalizes 11-digit MFS number; masks display. |
| `ReportReference` | `FS-R-YYYY-XXXXXX`; unique; never reused. |
| `CaseReference` | `FS-C-YYYY-XXXXXX`; unique; never reused. |
| `MoneyBand` | Enum bands instead of exact amounts by default. |
| `EvidenceHash` | 64-char lowercase SHA-256. |
| `Locale` | `bn` or `en`. |
| `IncidentDate` | Not in the future; timezone-normalized to UTC. |

## 6. Invariants

1. A report cannot be published without review.
2. A number’s public status cannot be set directly by a reporter.
3. Evidence cannot be served without an authorization check and audit entry.
4. A closed case cannot be deleted; only archived.
5. A dispute cannot be resolved by the same person who raised it, unless an admin records a second approval.
6. A report cannot link to evidence owned by another report or case.
7. Public references are unique and immutable.
8. Reporter identity is never exposed to other reporters or partners.
9. Audit events are append-only.
10. No external integration can be enabled without an authorization record and configuration flag.

## 7. Domain events

See [ARCHITECTURE.md](ARCHITECTURE.md#6-domain-events). Events carry identifiers and minimal metadata, never raw evidence or full PII.

## 8. Privacy boundaries

| Data | Classification | Public | Staff | Partner |
| --- | --- | --- | --- | --- |
| Number canonical value | Public | Yes, masked where needed | Yes | Scoped |
| Number status | Public | Yes | Yes | Scoped |
| Report narrative | Confidential | No | Authorized | No |
| Reporter identity | Restricted | No | Need-to-know | No |
| Evidence files | Restricted | No | Authorized + audited | Only by agreement |
| Case notes | Restricted | No | Case members | No |
| Aggregate statistics | Public/Internal | Suppressed small cells | Yes | Approved |
| Audit logs | Restricted | No | Auditors | No |
