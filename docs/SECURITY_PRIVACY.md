# Security and Privacy

## 1. Security objectives

1. Protect reporters’ identities and evidence.
2. Prevent false or premature public accusations.
3. Keep privileged access least-privilege and fully audited.
4. Preserve evidence integrity.
5. Resist common web abuse: scraping, enumeration, spam, and injection.
6. Make privacy rights (access, correction, deletion) operationally possible.

## 2. Trust boundaries

```mermaid
flowchart LR
    Internet[Untrusted internet] --> Edge[TLS / WAF / rate limit]
    Edge --> Public[Public app]
    Public --> DB[(MySQL)]
    Public --> Store[(Private evidence storage)]
    Staff[Staff network / VPN] --> Panels[Filament panels]
    Panels --> DB
    Panels --> Store
    Partner[Authorized partner] --> API[Scoped API]
    API --> DB
    API --> Store
    Ops[Operators] --> Infra[Servers, secrets, backups]
```

Assumptions:

- TLS terminates at the edge with modern ciphers; HTTP redirects to HTTPS.
- Public traffic is untrusted. Staff access is protected by strong authentication and, in production, network restrictions where feasible.
- Partners are authenticated and scoped; no partner is trusted by default.

## 3. Threat model (STRIDE)

| Threat | Example | Controls |
| --- | --- | --- |
| **Spoofing** | Credential stuffing, stolen session | Password hashing, rate limits, session regeneration, optional 2FA, secure cookies, idle timeout |
| **Tampering** | Altering evidence or status | SHA-256 evidence hashes, append-only audit, transactions, row locks, immutable storage |
| **Repudiation** | Staff denies changing a status | Audited actor, reason, before/after, IP, correlation ID |
| **Information disclosure** | Evidence URL leaked; PII exposed | Private disk, signed short-lived URLs, authorization, masking, no PII in logs, least privilege |
| **Denial of service** | Search flooding, upload abuse | Per-IP and per-user throttles, size limits, queue offloading, CDN/WAF |
| **Elevation of privilege** | Reporter accesses staff action | Policies on every action, panel access checks, tests for forbidden paths |
| **Scraping/enumeration** | Harvesting number statuses | Rate limits, no exact counts, no bulk public API, anomaly monitoring |
| **Malicious upload** | Executable or polyglot file | MIME sniffing, extension allowlist, size limits, private storage, quarantine, no execution |
| **Supply chain** | Compromised dependency | Lockfiles, `composer audit`, Dependabot/Renovate, pinned CI actions |

## 4. Authentication

- Passwords hashed with bcrypt (Laravel default) or Argon2id where available. Never reversible encryption.
- Minimum password length 12 for staff; encourage passphrases. Check against a breached-password list in Phase 9 if feasible.
- Email verification required for report tracking and notifications.
- Password reset tokens are single-use, hashed at rest, and expire (default 60 minutes).
- Login throttling per email + IP; generic error messages to prevent account enumeration.
- Sessions: regenerate on login, invalidate on logout, `HttpOnly`, `Secure`, `SameSite=Lax` in production, idle and absolute lifetimes.
- Staff 2FA (TOTP) is implemented with Filament app authentication, recovery codes, replay prevention, and a web-login challenge. It is required for privileged roles in production and configurable through `SECURITY_REQUIRE_2FA`; automated tests disable enforcement except in the dedicated 2FA suite.
- Partner API uses Sanctum tokens with scopes; tokens are hashed at rest, shown once, rotatable, and revocable.

## 5. Authorization

- Every controller, Livewire action, Filament action, and API endpoint authorizes explicitly.
- Policies live with their module. Permissions follow `module.action`.
- Panel access:
  - `/staff` requires an operational role.
  - `/admin` requires an administrative role.
  - No role means no panel access.
- Reporters can only see their own reports and messages.
- Case access requires assignment or explicit case permission.
- Evidence access requires authorization on the parent report/case and an audit event.
- Auditors are read-only.
- Deny by default: new routes and actions start closed.

See [RBAC.md](RBAC.md) for the role matrix.

## 6. Input, output, and uploads

- Validate all input with Form Requests or Livewire validation; use allowlists for enums.
- Eloquent/query builder with bound parameters; no raw SQL interpolation.
- Escape output in Blade by default; avoid `{!! !!}` except for sanitized CMS HTML.
- CMS HTML is sanitized server-side with an allowlist before storage or render.
- CSRF protection on all state-changing web routes; API uses token auth and does not rely on cookies.
- Uploads:
  - Allowed: JPEG, PNG, WebP, PDF (and HEIC only if conversion is supported).
  - Reject executables, scripts, archives, and SVG by default.
  - Max size from `EVIDENCE_MAX_KB` (default 10 MB per file), with a per-report total limit.
  - Verify MIME by content, not just extension; re-encode images where feasible.
  - Store outside the web root with randomized names; never trust original filenames.
  - Compute SHA-256 at upload; store metadata only.
  - Quarantine files when scanning is unavailable.
- Evidence downloads use short-lived signed URLs and an authorization check before signing.
- No public directory listing; disable PHP execution in storage paths.

## 7. Privacy by design

### Data classification

| Class | Examples | Handling |
| --- | --- | --- |
| **Public** | Published articles, number status labels | May be indexed; no PII |
| **Internal** | Aggregate counts, operational dashboards | Staff only |
| **Confidential** | Report narratives, case notes | Need-to-know staff |
| **Restricted** | Reporter identity, evidence, audit logs, tokens | Explicit authorization + audit |

### Minimization

- Do not collect NID numbers, full account credentials, or exact addresses.
- Amounts are stored as bands by default.
- Guest contact is stored as a hash plus verification timestamp; raw contact is not retained longer than needed for verification.
- Public number results show bands, not exact report counts.
- Intelligence rules are mock, deterministic, explainable, and disabled by default; they never publish a status or accusation.
- Signals require analyst confirmation or dismissal with a reason, and both evaluation and review are audited.
- Analytics use aggregate data with small-cell suppression (minimum group size, for example 5).

### Consent and transparency

- Clear notice before report submission: what is collected, why, who can see it, and how to request correction.
- Optional consent for using a de-identified summary in public awareness content.
- Privacy notice and terms reviewed by local counsel before launch.
- No dark patterns; consent is not bundled with unrelated processing.

### Rights

- Access: authenticated users can export their reports and profile data.
- Correction: users can request correction of their own data; disputes handle public status corrections.
- Deletion: a confirmed request immediately deactivates the account; `privacy:anonymize-due` anonymizes eligible accounts after the cooling period and completes linked deletion requests. Legal holds override deletion.
- Objection: marketing/optional communications can be disabled.
- Requests are logged and fulfilled within the documented SLA; deletion and anonymization events are audited.

## 8. Evidence integrity and chain of custody

- Every upload gets a SHA-256 hash and immutable metadata (uploader, time, size, MIME).
- Evidence is never edited in place. Corrections create a new version linked to the original.
- Access is logged with actor, action, IP, and timestamp.
- Deletion requires retention eligibility, no legal hold, and an audited reason.
- Exports for legal requests are logged and watermarked where feasible.
- Backups are encrypted and access-controlled.

## 9. Logging and monitoring

- Log authentication events, authorization denials, status changes, evidence access, exports, and admin actions.
- Never log passwords, tokens, full evidence URLs, raw contact data, or report narratives.
- Use structured logs with correlation IDs.
- Alert on: spikes in 401/403, repeated upload failures, unusual evidence access, mass exports, queue backlog, and database errors.
- Audit logs are separate from application logs and retained per policy.
- Time synchronization (NTP) is required for reliable audit timestamps.

## 10. Infrastructure and operations

- Secrets live in environment/secret manager, never in git. `.env` is ignored.
- Production debug is off; detailed errors go to logs only.
- HTTPS everywhere with HSTS; secure headers: `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, frame restrictions, and a CSP compatible with Filament/Livewire.
- Database and object storage are not publicly reachable.
- Least-privilege database users; migrations use a separate deploy user where possible.
- Backups encrypted, tested, and access-logged.
- Dependency scanning and lockfiles committed. CI runs `composer audit`, `npm audit --audit-level=high`, and a Trivy filesystem scan for dependency, secret, and configuration findings; the same workflow can scan a container image when a Dockerfile is introduced.
- CI blocks on failing tests, static analysis, formatting, and known vulnerabilities.
- Admin panel access restricted by role and, where possible, network allowlist or VPN.
- Rate limits on login, search, report submission, evidence upload, and partner APIs.

## 11. Abuse prevention

- Public search: per-IP and per-session limits, with progressive delays and CAPTCHA only if abuse is detected.
- Report submission: idempotency, duplicate detection, contact verification, and moderation.
- Evidence: per-report quotas, size limits, and quarantine.
- Partner APIs: per-client rate limits and scopes; audit every request.
- Monitor for scraping patterns and block responsibly without collecting extra PII.
- Do not expose internal IDs or sequential public references that enable enumeration.

## 12. Secure development

- Threat model updates for each phase.
- Security review checklist in pull requests affecting auth, PII, evidence, or public status.
- Tests must cover forbidden access (IDOR, cross-report access, panel access).
- No real external integrations in development or CI; use fakes/mocks.
- Seed data uses synthetic identities only.
- Production data is never copied to development without anonymization.

## 13. Incident response

1. **Detect** via alerts, reports, or audit review.
2. **Contain** by revoking sessions/tokens, disabling accounts, rotating secrets, or taking features offline.
3. **Assess** scope, data involved, and legal notification duties.
4. **Eradicate** the cause and patch.
5. **Recover** from verified backups if needed.
6. **Notify** affected users and authorities as required by law and policy.
7. **Review** within 14 days; update controls and documentation.

Preserve logs and evidence; do not delete affected records. Record decisions in the incident log.

## 14. Legal and ethical guardrails

- FraudShield BD is not a court or law-enforcement agency.
- Reports are allegations; public wording must never imply guilt.
- Verification means “reviewed under our procedures”, not a criminal finding.
- Disputes and corrections must be accessible and timely.
- Partner data sharing requires a written agreement, a lawful basis, and audit.
- Law-enforcement requests are reviewed by authorized staff and legal counsel; responses are logged.
- Obtain Bangladeshi legal review, including under the Cyber Security Act 2023 and applicable data-protection rules, before launch.
