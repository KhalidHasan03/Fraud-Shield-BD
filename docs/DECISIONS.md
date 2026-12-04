# Architecture Decisions

This index records significant decisions. Each ADR is immutable once accepted; supersede it with a new ADR rather than rewriting history.

| ADR | Decision | Status | Date |
| --- | --- | --- | --- |
| [0001](adr/0001-modular-monolith.md) | Use a modular monolith | Accepted | 2026-12-02 |
| [0002](adr/0002-framework-stack.md) | Laravel 12 + Filament 5 + Livewire 4 + Tailwind 4 | Accepted | 2026-12-02 |
| [0003](adr/0003-pest-version-constraint.md) | Pin Pest 3.8.7 on PHP 8.2 | Accepted | 2026-12-02 |
| [0004](adr/0004-public-identifiers.md) | ULIDs and formatted references for public identifiers | Accepted | 2026-12-02 |
| [0005](adr/0005-evidence-storage.md) | Private evidence storage with hashes and signed access | Accepted | 2026-12-02 |
| [0006](adr/0006-public-status-model.md) | Reviewed status model, no automated accusations | Accepted | 2026-12-02 |
| [0007](adr/0007-mock-first-integrations.md) | Mock-first external integrations | Accepted | 2026-12-02 |
| [0008](adr/0008-mysql-8-4-lts.md) | MySQL 8.4 LTS | Accepted | 2026-12-02 |
| [0009](adr/0009-case-record-model-name.md) | Use `CaseRecord` for the case aggregate model | Accepted | 2026-12-02 |
| [0010](adr/0010-explainable-risk-signals.md) | Explainable risk signals with mock rules and human review | Accepted | 2026-12-02 |
| [0011](adr/0011-coarse-location-and-suppression.md) | Coarse location capture, division-level aggregates, and small-cell suppression | Accepted | 2026-12-02 |
| [0012](adr/0012-partner-api-token-and-webhook-security.md) | Scoped partner tokens, idempotent writes, and signed webhooks | Accepted | 2026-12-02 |

## Decision themes

- **Safety and privacy are architectural constraints**, not UI copy. They determine status derivation, storage, access, and audit.
- **Operational simplicity beats distributed complexity** at this stage. A modular monolith keeps transactions and authorization coherent.
- **No invented access.** External integrations are contracts and mocks until written authorization exists.
- **Version constraints are documented.** Pest 3 is a deliberate compatibility choice, not an oversight.

## Adding an ADR

1. Copy the structure from an existing ADR.
2. Number it sequentially.
3. State context, decision, consequences, and alternatives.
4. Link it from this index and any affected documents.
5. Never rewrite an accepted ADR; supersede it.
