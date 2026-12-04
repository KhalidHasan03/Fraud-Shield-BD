# ADR 0008: MySQL 8.4 LTS

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

The application needs reliable transactions, strong indexing, JSON support, and familiar hosting in Bangladesh. The local environment uses MySQL 8.4 LTS on port `3307`; production can use a managed MySQL 8.4 service.

## Decision

- Use **MySQL 8.4 LTS** with InnoDB and `utf8mb4`.
- Store timestamps in UTC; render in `Asia/Dhaka`.
- Use JSON columns only for flexible metadata, not relational data.
- Use database-level constraints and indexes for integrity and lookup performance.
- Use SQLite in-memory for fast unit/feature tests and a MySQL integration suite for engine-specific behavior.

## Consequences

**Positive**

- Mature ecosystem and operational familiarity.
- Strong transactional guarantees for reports, evidence metadata, and cases.
- Good JSON and indexing support.
- Managed hosting options are widely available.

**Negative**

- Some analytics queries may need optimization or read replicas.
- SQLite tests can miss MySQL-specific behavior.
- Operational care is needed for migrations on large tables.

**Mitigations**

- Integration suite on MySQL 8.4.
- Query review and indexes for known access paths.
- Backward-compatible migrations and online schema change practices where needed.

## Alternatives considered

- **PostgreSQL:** strong option, but the team and hosting environment favor MySQL; no feature gap justifies switching now.
- **SQLite in production:** rejected for concurrency and operational limits.
- **MariaDB:** local environment initially had MariaDB 10.4, but MySQL 8.4 LTS was installed to match the target.
