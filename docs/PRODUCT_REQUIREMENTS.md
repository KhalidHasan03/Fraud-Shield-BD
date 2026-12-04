# Product Requirements

This document defines the product behavior for FraudShield BD. Requirements use **MUST**, **SHOULD**, and **MAY** in the RFC 2119 sense. Phase references map to [ROADMAP.md](ROADMAP.md).

## 1. Personas

| Persona | Context | Goals | Constraints |
| --- | --- | --- | --- |
| **Rima, scam victim** | Lost money via a fake buyer; anxious; mobile-first | Preserve evidence, report quickly, know next steps | Low digital confidence; may use limited data |
| **Sabbir, concerned citizen** | About to send money to an unknown number | Check whether the number has reports | Needs a fast, clear answer |
| **Nusrat, moderator** | Reviews incoming reports | Triage, detect duplicates, request clarification | High volume; must avoid bias |
| **Rafiq, investigator** | Builds cases from linked reports | Link numbers, review evidence, record outcomes | Strict confidentiality |
| **Tania, analyst** | Produces aggregate insight | Spot patterns; export safe summaries | Cannot access raw PII without approval |
| **Mehedi, partner manager** | Manages authorized organizations | Onboard partners, scope access, review API use | Legal agreements required |
| **Farah, content editor** | Publishes awareness content | Keep Bangla/English guidance accurate | No legal advice |
| **Arif, auditor** | Reviews privileged actions | Verify access and decisions | Read-only |
| **Shila, administrator** | Runs the platform | Manage users, roles, settings | Cannot bypass audit |

## 2. Core journeys

### 2.1 Check a number

```mermaid
flowchart LR
    A[Enter number] --> B{Valid BD number?}
    B -- No --> C[Show format guidance]
    B -- Yes --> D{Public status available?}
    D -- No reports --> E[No reports found + caution note]
    D -- Reports --> F[Show reviewed status + report count band]
    F --> G[Explain status and next steps]
    E --> H[Offer report / learn more]
    G --> H
```

Rules:

- The public result **MUST NOT** reveal reporter identities, account-holder names, NIDs, addresses, or raw evidence.
- A count **MUST** be shown as a band (for example “3–5 reports”), not an exact count that could enable inference.
- “No reports found” **MUST NOT** be described as “safe”.
- Status **MUST** be derived from reviewed reports only.

### 2.2 Report fraud

```mermaid
flowchart LR
    A[Start report] --> B[Safety and privacy notice]
    B --> C[Incident details]
    C --> D[Subject numbers/accounts]
    D --> E[Evidence upload]
    E --> F[Contact preference]
    F --> G[Review summary]
    G --> H[Submit]
    H --> I[Complaint reference]
    I --> J[Track status]
```

Rules:

- Guests **MAY** report with a verified contact channel; registered users **MUST** be able to track reports in a dashboard.
- The flow **MUST** autosave drafts for registered users.
- Evidence **MUST** be optional but encouraged, with clear guidance.
- Submission **MUST** be idempotent per client token to prevent duplicates.
- The user **MUST** receive a reference in the form `FS-R-YYYY-XXXXXX`.

### 2.3 Investigate a case

```mermaid
flowchart LR
    A[Report reviewed] --> B{Linked pattern?}
    B -- Yes --> C[Link to case]
    B -- No --> D[Create case]
    C --> E[Assign investigator]
    D --> E
    E --> F[Review evidence]
    F --> G[Record findings]
    G --> H{Outcome}
    H -- Verified --> I[Update number status]
    H -- Insufficient --> J[Close with reason]
    H -- Referral --> K[Record partner referral]
```

## 3. Functional requirements

### 3.1 Public experience (Phase 3)

| ID | Requirement | Priority |
| --- | --- | --- |
| PUB-01 | Public landing page in Bangla by default with English switch. | MUST |
| PUB-02 | Public number lookup with validation for BD phone and MFS numbers. | MUST |
| PUB-03 | Privacy-masked status result with explanation and report bands. | MUST |
| PUB-04 | Educational content on scam types, prevention, and reporting. | MUST |
| PUB-05 | Victim assistance checklist with printable/shareable steps. | MUST |
| PUB-06 | Accessible, mobile-first pages that work on slow connections. | MUST |
| PUB-07 | Public search rate limiting and abuse protection. | MUST |
| PUB-08 | “No reports found” must include a safety caution. | MUST |
| PUB-09 | No public display of raw reports, evidence, or PII. | MUST |

### 3.2 Identity and access (Phase 2)

| ID | Requirement | Priority |
| --- | --- | --- |
| IAM-01 | Email/password registration and login for public users. | MUST |
| IAM-02 | Email verification for report tracking and notifications. | MUST |
| IAM-03 | Password reset with single-use, time-limited tokens. | MUST |
| IAM-04 | Staff accounts are created by administrators, not self-service. | MUST |
| IAM-05 | Role-based access control with least privilege. | MUST |
| IAM-06 | Separate staff and admin panel access rules. | MUST |
| IAM-07 | Session security: regeneration, expiry, secure cookies in production. | MUST |
| IAM-08 | Optional two-factor authentication for privileged roles. | SHOULD |
| IAM-09 | Account deletion/deactivation with retention-aware anonymization. | MUST |

### 3.3 Organizations (Phase 2)

| ID | Requirement | Priority |
| --- | --- | --- |
| ORG-01 | Organization profiles with type, status, and verification. | MUST |
| ORG-02 | Organization members and roles. | MUST |
| ORG-03 | Organization onboarding requires admin approval. | MUST |
| ORG-04 | Partner access is scoped to agreements and permissions. | MUST |
| ORG-05 | Organization activity is audited. | MUST |

### 3.4 Number intelligence (Phase 3)

| ID | Requirement | Priority |
| --- | --- | --- |
| NUM-01 | Normalize BD phone and MFS numbers to a canonical form. | MUST |
| NUM-02 | Track number status: `unreviewed`, `reported`, `under_review`, `verified`, `disputed`, `cleared`. | MUST |
| NUM-03 | Status changes require moderation/investigation action and reason. | MUST |
| NUM-04 | Public status uses reviewed data only. | MUST |
| NUM-05 | Detect duplicate reports for the same incident window. | MUST |
| NUM-06 | Support number aliases (for example country-code variants). | SHOULD |
| NUM-07 | Provide internal number timeline of reports and status changes. | MUST |

### 3.5 Reporting (Phase 4)

| ID | Requirement | Priority |
| --- | --- | --- |
| REP-01 | Multi-step report flow with safety notice and consent. | MUST |
| REP-02 | Capture incident type, date/time, channel, amount band, and description. | MUST |
| REP-03 | Capture subject numbers/accounts with relation to incident. | MUST |
| REP-04 | Support draft autosave for authenticated users. | MUST |
| REP-05 | Generate unique reference and confirmation. | MUST |
| REP-06 | Allow guest reporting with contact verification. | SHOULD |
| REP-07 | Allow users to add information after submission. | MUST |
| REP-08 | Provide status tracking and notification preferences. | MUST |
| REP-09 | Prevent duplicate submissions via idempotency key. | MUST |
| REP-10 | Never expose other reporters’ data to a reporter. | MUST |

### 3.6 Evidence (Phase 4)

| ID | Requirement | Priority |
| --- | --- | --- |
| EVD-01 | Store evidence on a private disk; never in the public web root. | MUST |
| EVD-02 | Validate MIME type, extension, size, and dimensions. | MUST |
| EVD-03 | Compute and store SHA-256 hash for integrity. | MUST |
| EVD-04 | Serve evidence through short-lived signed URLs after authorization. | MUST |
| EVD-05 | Audit every evidence view, download, and deletion. | MUST |
| EVD-06 | Support images and PDFs; reject executables and archives by default. | MUST |
| EVD-07 | Strip unsafe metadata where feasible. | SHOULD |
| EVD-08 | Retention and legal-hold rules apply to deletion. | MUST |
| EVD-09 | Quarantine unscannable or suspicious files. | SHOULD |

### 3.7 Cases (Phase 5)

| ID | Requirement | Priority |
| --- | --- | --- |
| CAS-01 | Create cases from one or more reports. | MUST |
| CAS-02 | Assign lead investigator and collaborators with roles. | MUST |
| CAS-03 | Track status: `open`, `triaged`, `investigating`, `pending_partner`, `resolved`, `closed`. | MUST |
| CAS-04 | Maintain a chronological timeline of actions. | MUST |
| CAS-05 | Add internal notes with visibility controls. | MUST |
| CAS-06 | Link subjects, reports, evidence, and partner referrals. | MUST |
| CAS-07 | Record outcome and reason on closure. | MUST |
| CAS-08 | Enforce authorization on every case action. | MUST |
| CAS-09 | Provide audited export for authorized legal requests. | SHOULD |
| CAS-10 | Prevent deletion of closed cases; allow archiving. | MUST |

### 3.8 Notifications (Phase 5)

| ID | Requirement | Priority |
| --- | --- | --- |
| NOT-01 | In-app notifications for report and case updates. | MUST |
| NOT-02 | Email notifications with unsubscribe/preference controls. | MUST |
| NOT-03 | SMS/telecom delivery is mocked and disabled by default. | MUST |
| NOT-04 | No sensitive evidence or PII in notification content. | MUST |
| NOT-05 | Delivery attempts and failures are logged. | MUST |
| NOT-06 | Respect quiet hours and user locale. | SHOULD |

### 3.9 Intelligence (Phase 6, scaffold)

| ID | Requirement | Priority |
| --- | --- | --- |
| INT-01 | Rule-based pattern detection (repeat numbers, shared accounts, similar MO). | MUST |
| INT-02 | Risk signals are explanatory and auditable. | MUST |
| INT-03 | Analysts can review and dismiss signals. | MUST |
| INT-04 | No automated public accusation or automated case closure. | MUST |
| INT-05 | Aggregate reporting with small-cell suppression. | MUST |
| INT-06 | Machine-learning scoring is out of scope for the MVP. | MAY |

### 3.10 Location (Phase 7, scaffold)

| ID | Requirement | Priority |
| --- | --- | --- |
| LOC-01 | Bangladesh division/district/upazila reference data. | MUST |
| LOC-02 | Store coarse incident location only when provided. | MUST |
| LOC-03 | Public views show aggregate regions, not precise locations. | MUST |
| LOC-04 | No device GPS tracking. | MUST |

### 3.11 Partners (Phase 8, scaffold)

| ID | Requirement | Priority |
| --- | --- | --- |
| PRT-01 | Partner organizations, API clients, and scopes. | MUST |
| PRT-02 | Token issuance, rotation, and revocation. | MUST |
| PRT-03 | Signed webhooks with replay protection. | MUST |
| PRT-04 | Mock adapters for MFS, telecom, bank, and law enforcement. | MUST |
| PRT-05 | No production integration without written authorization. | MUST |
| PRT-06 | Partner access is rate-limited and audited. | MUST |

### 3.12 Audit and compliance (Phase 1/9)

| ID | Requirement | Priority |
| --- | --- | --- |
| AUD-01 | Append-only audit events for privileged actions. | MUST |
| AUD-02 | Audit evidence access and PII access. | MUST |
| AUD-03 | Auditors have read-only access. | MUST |
| AUD-04 | Logs redact secrets, tokens, and sensitive payloads. | MUST |
| AUD-05 | Retention and export policies are documented and enforced. | MUST |
| AUD-06 | Security headers and dependency scanning in CI. | MUST |

### 3.13 Content (Phase 3)

| ID | Requirement | Priority |
| --- | --- | --- |
| CNT-01 | Bangla/English articles, FAQs, and scam guides. | MUST |
| CNT-02 | Draft, review, publish, and archive workflow. | MUST |
| CNT-03 | SEO metadata and clean URLs. | SHOULD |
| CNT-04 | Content disclaimer: information, not legal advice. | MUST |
| CNT-05 | Version history for published content. | SHOULD |

## 4. Non-functional requirements

| Area | Requirement |
| --- | --- |
| Performance | Public pages LCP ≤ 2.5s on a mid-range mobile connection; number lookup p95 ≤ 500ms excluding network. |
| Availability | 99.5% monthly target at launch; graceful maintenance mode. |
| Scalability | Horizontal web/queue scaling; evidence on object storage. |
| Security | OWASP ASVS Level 2 alignment for public and staff surfaces. |
| Privacy | Data minimization; PII masking; retention automation. |
| Accessibility | WCAG 2.2 AA for public and staff flows. |
| Localization | Bangla default; English parity for public content; `Asia/Dhaka` display timezone; UTC storage. |
| Observability | Structured logs, error tracking, audit trail, health endpoint. |
| Backup | Encrypted daily database backups; evidence versioning; restore drills. |
| Compatibility | Latest two versions of Chrome, Firefox, Safari, and Edge; Android 10+. |
| Testability | Deterministic tests; no real external calls in CI. |

## 5. Assumptions and dependencies

- MySQL 8.4 LTS is available in production.
- Object storage with private buckets and signed URLs is available.
- Email delivery is configured; SMS remains mocked.
- Legal review is completed before public launch.
- Partner integrations require signed agreements and technical authorization.
- Bangladesh location reference data is licensed or public-domain.

## 6. Risks and mitigations

| Risk | Impact | Mitigation |
| --- | --- | --- |
| False or malicious reports | Harm to individuals | Review before publication; dispute flow; evidence checks; audit. |
| PII leakage | Severe legal and ethical harm | Minimization, masking, private storage, access audits. |
| Defamation claims | Legal exposure | No auto-accusation; careful wording; correction process; legal review. |
| Evidence tampering | Loss of trust | Hashing, immutable storage, chain-of-custody log. |
| Partner misuse | Privacy breach | Scoped tokens, rate limits, agreements, audit. |
| Low-literacy users | Failed reporting | Bangla-first plain language, guided steps, support channel. |
| Abuse of search | Harassment | Rate limits, no exact counts, no PII, monitoring. |
