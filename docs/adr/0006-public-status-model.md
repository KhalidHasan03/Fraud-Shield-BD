# ADR 0006: Public Status Model

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

Publishing raw fraud allegations can harm innocent people and create legal exposure. At the same time, hiding all information makes the service useless. Users need a clear signal without implying a criminal verdict.

## Decision

- Public status is derived only from **reviewed** reports and investigation outcomes.
- Statuses: `unreviewed`, `reported`, `under_review`, `verified`, `disputed`, `cleared`.
- `reported` means reviewed reports exist but are not verified.
- `verified` means reviewed and substantiated under policy; it is not a criminal conviction.
- `cleared` means available evidence did not substantiate reports; it is not a guarantee of safety.
- Report counts are shown as bands (`none`, `1-2`, `3-5`, `6-10`, `10+`), never exact counts.
- Changes to `verified`, `cleared`, or `disputed` require a reason and second review.
- No automated accusation, blocking, or publication.
- Public copy follows the approved vocabulary and always includes a disclaimer.

## Consequences

**Positive**

- Reduces defamation and privacy risk.
- Gives users honest, calibrated information.
- Creates a defensible moderation process.

**Negative**

- More human review work.
- Status can lag behind reports.
- Users may misinterpret `reported` despite explanations.

**Mitigations**

- Plain-language explanations next to every status.
- Dispute and correction workflow.
- Moderation SLAs and staffing.
- Legal review of wording before launch.

## Alternatives considered

- **Publish raw reports:** rejected for privacy, defamation, and abuse.
- **Binary safe/unsafe label:** rejected as misleading and harmful.
- **Exact report counts:** rejected for inference and harassment risk.
- **Automated scoring as public status:** rejected; not explainable or fair enough.
