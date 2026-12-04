# ADR 0005: Private Evidence Storage

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

Evidence can contain transaction receipts, screenshots, identity fragments, and personal conversations. A public URL or web-root storage would be a severe privacy breach. Investigators also need confidence that files were not altered.

## Decision

- Store evidence on a **private disk** configured by `EVIDENCE_DISK`; never under `public/`.
- Randomize stored filenames; never trust the original filename.
- Validate MIME by content and enforce an allowlist and size limit.
- Compute SHA-256 at upload and store it with immutable metadata.
- Serve files only after an authorization check, through a short-lived signed URL.
- Audit every view, download, delete, and export.
- Support quarantine and explicit status (`pending`, `stored`, `quarantined`, `rejected`, `deleted`).
- Enforce retention and legal holds before deletion.
- Keep thumbnails private too.

## Consequences

**Positive**

- Strong privacy boundary.
- Tamper evidence via hashes.
- Clear audit trail for sensitive access.
- Works with local storage in development and object storage in production.

**Negative**

- Signed URLs add complexity.
- Object storage costs and lifecycle rules must be managed.
- Large uploads need queue processing and cleanup for orphans.

**Mitigations**

- Centralize access in the Evidence module.
- Test signed URL expiry and unauthorized access.
- Scheduled orphan cleanup with audit.

## Alternatives considered

- **Public disk with obscure names:** rejected; security by obscurity fails.
- **Store files in MySQL:** rejected for size, backup, and streaming issues.
- **No hashing:** rejected; weak integrity and chain of custody.
