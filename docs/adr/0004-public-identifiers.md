# ADR 0004: Public Identifiers

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

Public references appear in URLs, emails, and conversations. Sequential IDs leak volume and invite enumeration. Report and case references must be easy to read and verify.

## Decision

- Internal primary keys remain `bigint` auto-increment for joins and performance.
- Public-facing records receive a `public_id` ULID (26 characters).
- Human-facing report references use `FS-R-YYYY-XXXXXX`.
- Human-facing case references use `FS-C-YYYY-XXXXXX`.
- Public references are unique, immutable, and never reused.

## Consequences

**Positive**

- No volume disclosure from URLs.
- Readable references for support conversations.
- Stable identifiers across systems.

**Negative**

- Slightly larger indexes for `public_id`.
- Reference generation needs collision handling and uniqueness constraints.
- Two identifier concepts to keep clear.

**Mitigations**

- Generate references inside the transaction with a retry on unique violation.
- Use ULIDs for sortable public IDs.
- Never expose internal IDs in public APIs.

## Alternatives considered

- **UUIDv4 only:** less readable, no natural ordering.
- **Sequential public IDs:** rejected for enumeration and volume leakage.
- **Random short codes:** higher collision risk and weaker auditability.
