# Workflows

## 1. Conventions

Every workflow defines:

- **Trigger** and **actors**
- **Preconditions**
- **Steps** and **state transitions**
- **Postconditions**
- **Audit events**
- **Failure handling**

All privileged workflows require authorization and produce audit events. Times are UTC in storage, `Asia/Dhaka` in UI.

## 2. Report submission

```mermaid
sequenceDiagram
    participant U as Reporter
    participant W as Report wizard
    participant S as SubmitReport action
    participant DB as Database
    participant EV as Evidence
    participant N as Notifications
    participant A as Audit

    U->>W: Complete steps + consent
    W->>S: Submit with idempotency key
    S->>DB: Begin transaction
    S->>DB: Create report (submitted)
    S->>DB: Upsert canonical numbers
    S->>EV: Attach evidence metadata
    S->>DB: Write status history
    S->>DB: Commit
    S-->>N: ReportSubmitted (after commit)
    N-->>U: Confirmation + reference
    S->>A: Audit report.submitted
    S-->>W: Reference + tracking link
```

**Actors:** guest (verified contact) or authenticated user.

**Preconditions:** consent accepted; at least one incident type and one subject; valid contact; evidence optional.

**Steps:**

1. Validate input and normalize numbers.
2. Check idempotency key for the reporter; return the existing result if present.
3. Create the report in `submitted` state.
4. Upsert numbers and link with relation.
5. Persist evidence metadata after successful private upload; compensate on failure.
6. Write status history.
7. Commit; dispatch `ReportSubmitted`.
8. Send confirmation with reference and privacy reminder.

**Postconditions:** report visible to moderation; reporter can track; no public status change yet.

**Failure:** validation returns field errors and preserves input; upload failure keeps the draft and explains which file failed; transaction failure returns a safe error and a correlation ID.

**Audit:** `report.submitted`, `evidence.uploaded` for each file.

## 3. Moderation and triage

```mermaid
flowchart LR
    A[Submitted] --> B{Duplicate or abusive?}
    B -- Duplicate --> C[Merge / mark duplicate]
    B -- Abusive --> D[Reject with reason]
    B -- Valid --> E[Request missing info]
    E --> F{Reporter responds?}
    F -- Yes --> G[Under review]
    F -- No, after SLA --> H[Close insufficient]
    B -- Complete --> G
    G --> I{Evidence sufficient?}
    I -- Yes --> J[Recommend verified]
    I -- No --> K[Reject or close insufficient]
    J --> L[Second review]
```

**Actors:** moderator, senior moderator.

**Rules:**

- Duplicate detection compares subject numbers, incident window, and description similarity. A human confirms merges.
- Requests for information use a structured message; the SLA is visible to the reporter.
- Rejections require a reason from an allowlist plus an optional note.
- Verification recommendations require a second reviewer before changing a public number status.
- Moderators cannot access evidence they do not need; evidence access is audited.

**Audit:** `report.triaged`, `report.info_requested`, `report.rejected`, `report.duplicate_linked`.

## 4. Number status change

```mermaid
sequenceDiagram
    participant M as Moderator
    participant I as Investigator
    participant A as ApproveStatus action
    participant N as Number
    participant P as Public cache
    participant AU as Audit
    participant NO as Notifications

    M->>A: Recommend status + reason + links
    I->>A: Approve (second reviewer)
    A->>N: Lock row, validate transition
    A->>N: Update status + timestamps
    A->>P: Invalidate public status cache
    A->>AU: Audit number.status_changed
    A-->>NO: NumberStatusChanged (after commit)
```

**Preconditions:** at least one reviewed report or investigation outcome; a reason; second approval for `verified`, `cleared`, or `disputed`.

**Rules:**

- Allowed transitions follow the state machine in [DOMAIN_MODEL.md](DOMAIN_MODEL.md#4-state-machines).
- Status changes are transactional and row-locked.
- Public cache is invalidated after commit.
- The reason is internal; the public explanation uses approved language.
- Affected reporters may be notified that their report contributed to a status update, without exposing other reporters.

**Audit:** `number.status_changed` with before/after and reason.

## 5. Case lifecycle

```mermaid
flowchart TD
    A[Reports ready] --> B[Open case]
    B --> C[Triage and priority]
    C --> D[Assign lead + collaborators]
    D --> E[Investigate: link reports, review evidence]
    E --> F{Partner needed?}
    F -- Yes --> G[Create referral]
    G --> H[Await response]
    H --> E
    F -- No --> I[Record findings]
    I --> J{Outcome}
    J -- Substantiated --> K[Resolve + status update]
    J -- Insufficient --> L[Close with reason]
    K --> M[Review and close]
    L --> M
    M --> N[Archive after retention]
```

**Actors:** investigator, lead investigator, partner manager, senior reviewer.

**Rules:**

- Cases link one or more reports; a report may link to multiple cases only with a reason.
- Assignments are explicit; unassigned case access is denied except for admins with a reason.
- Notes are visible to case members; `lead_only` notes are restricted.
- Closing requires an outcome and reason. Closed cases are immutable except for controlled annotations.
- Status changes that affect a number go through the number status workflow.

**Audit:** `case.opened`, `case.assigned`, `case.note_added`, `case.referral_created`, `case.resolved`, `case.closed`.

## 6. Evidence upload and access

```mermaid
sequenceDiagram
    participant U as Uploader
    participant C as Controller
    participant V as Validator
    participant S as Private storage
    participant DB as Database
    participant A as Audit
    participant AU as Auditor

    U->>C: Upload file
    C->>V: Authorize, size, MIME, extension
    V->>S: Store with random name
    S-->>V: Path
    V->>V: Compute SHA-256
    V->>DB: Save metadata (pending then stored)
    V->>A: Audit evidence.uploaded
    AU->>C: Request view
    C->>C: Authorize on parent + permission
    C->>A: Audit evidence.viewed
    C-->>AU: Temporary signed URL
```

**Rules:**

- Upload requires an authenticated user or a verified guest flow with a short-lived upload token.
- Files never land in `public/`.
- Invalid type/size is rejected before storage where possible; otherwise the stored object is deleted.
- Duplicate hashes on the same report are flagged, not silently accepted.
- Access requires permission on the parent report/case; downloads are logged.
- Deletion respects retention and legal hold.

**Audit:** `evidence.uploaded`, `evidence.viewed`, `evidence.downloaded`, `evidence.deleted`.

## 7. Dispute and correction

```mermaid
flowchart LR
    A[Dispute raised] --> B[Verify identity/authority]
    B --> C{Valid?}
    C -- No --> D[Reject with explanation]
    C -- Yes --> E[Open investigation]
    E --> F[Review reports and evidence]
    F --> G{Decision}
    G -- Upheld --> H[Correct or remove public status]
    G -- Partially upheld --> I[Amend wording/status]
    G -- Rejected --> J[Keep status, record reasons]
    H --> K[Notify affected parties]
    I --> K
    J --> K
    K --> L[Audit + close]
```

**Actors:** subject/representative, support agent, moderator, legal reviewer.

**Rules:**

- A dispute cannot be resolved by the person who raised it unless an admin records a second approval.
- Public correction is acknowledged with a timestamped note where appropriate.
- Evidence from the dispute is handled like all other evidence.
- Repeated malicious disputes are rate-limited and audited.

**Audit:** `dispute.raised`, `dispute.decided`, `number.status_corrected`.

## 8. Partner referral

```mermaid
sequenceDiagram
    participant C as Case team
    participant P as Partner manager
    participant A as Partner API
    participant O as Partner org
    participant AU as Audit

    C->>P: Request referral with approved summary
    P->>P: Verify agreement + scope
    P->>A: Create referral
    A->>O: Webhook / secure delivery (mock in dev)
    O-->>A: Acknowledge with external reference
    A->>C: Update referral status
    A->>AU: Audit referral.sent / referral.acknowledged
```

**Rules:**

- Referral content is limited to what the agreement permits.
- No raw evidence or reporter identity without explicit legal approval.
- Mock adapters are used in development and CI; real endpoints require configuration and authorization.
- All requests and responses are logged without secrets or unnecessary PII.

## 9. Account deletion and anonymization

```mermaid
flowchart LR
    A[User requests deletion] --> B[Verify identity]
    B --> C[Deactivate account]
    C --> D{Legal hold or open case?}
    D -- Yes --> E[Retain limited data, inform user]
    D -- No --> F[Anonymize PII after cooling period]
    F --> G[Retain aggregate/audit records]
    G --> H[Confirm completion]
```

**Rules:**

- A confirmed deletion request immediately deactivates the account and blocks login.
- A cooling period (default 30 days) allows reversal by staff before anonymization.
- `privacy:anonymize-due` runs daily, skips legal holds, anonymizes due accounts, and completes their open deletion requests.
- Reports and cases are retained under policy; reporter identity is replaced with a pseudonymous marker.
- Audit events retain the actor ID only as required for accountability; legal review approves the final approach.
- Evidence retention follows the parent record.

## 10. Legal or authorized data request

1. Receive request through the official channel.
2. Verify authority, scope, and legal basis with counsel.
3. Log the request and the decision.
4. Export only the minimum required data.
5. Watermark and encrypt the export; deliver through an approved channel.
6. Record the export and recipients in audit.
7. Retain the request record per policy.

No request is fulfilled based on an informal message. Emergency procedures require documented approval.

## 11. Notification delivery

- Business actions emit events after commit.
- Notifications are queued; failures retry with backoff.
- Content contains a reference and a safe summary, never evidence or PII.
- Users control email and in-app preferences; critical security notices cannot be disabled.
- SMS is mocked and disabled by default.
- Delivery attempts and failures are logged with redacted errors.

## 12. Retention and cleanup job

Runs daily:

1. Expire drafts older than the draft window.
2. Delete evidence past retention with no legal hold; audit each deletion.
3. Anonymize deactivated users after the cooling period.
4. Purge expired sessions, tokens, and idempotency keys.
5. Archive closed cases past the active window.
6. Emit a summary audit event with counts, not contents.

Failures alert operators and do not partially delete evidence without a recorded state.

## 13. Failure and escalation matrix

| Failure | User experience | Operator action |
| --- | --- | --- |
| Evidence storage unavailable | Report saved as draft; clear retry message | Check storage credentials and capacity |
| Queue backlog | Submission succeeds; notification delayed | Scale workers; check failed jobs |
| Email provider down | In-app notification still works | Retry; switch provider if configured |
| Database failover | Safe error with request ID | Failover; verify audit continuity |
| Suspected data breach | Feature may be paused | Follow incident response in SECURITY_PRIVACY.md |
