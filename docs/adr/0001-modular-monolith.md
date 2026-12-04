# ADR 0001: Use a Modular Monolith

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

FraudShield BD has distinct domains: identity, reporting, evidence, cases, intelligence, location, notifications, partners, content, and audit. The team is small, the domain is sensitive, and early correctness matters more than independent scaling. A single Laravel application with clear module boundaries keeps transactions and authorization coherent.

## Decision

Build a modular monolith:

- Each module lives under `app/Modules/<Module>` with its own models, migrations, actions, policies, HTTP layer, and Filament resources.
- Modules share a Core kernel and communicate through contracts, domain events, and read-only queries.
- Cross-module writes go through the owning module’s action.
- Module providers are registered in `config/modules.php` and `bootstrap/providers.php`.

## Consequences

**Positive**

- Simple deployment and local setup.
- Strong transactional consistency for reports, evidence, and cases.
- Easier authorization reasoning and testing.
- Clear seams for future extraction if needed.

**Negative**

- Discipline is required to prevent boundary erosion.
- Shared database migrations must be coordinated.
- A single deployable can become a bottleneck if modules grow unevenly.

**Mitigations**

- Architecture tests and code review enforce boundaries.
- Module-owned migrations and actions.
- Documented dependency rules in `ARCHITECTURE.md`.

## Alternatives considered

- **Microservices:** rejected for operational overhead, distributed transactions, and a small team.
- **Single-layer Laravel app:** rejected because it invites oversized controllers and unclear ownership.
- **Package-per-module (Composer path repositories):** deferred; more ceremony than needed now.
