# ADR 0009: CaseRecord Model Name

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

The domain model calls the case aggregate root `Case`. PHP reserves `case` as a keyword, so a class named `Case` cannot be declared safely or used consistently across tooling, static analysis, and framework conventions.

## Decision

- Name the Eloquent model `CaseRecord`.
- Map it explicitly to the `cases` database table.
- Keep `Case` as the domain term in documentation and user-facing language.
- Use `CaseRecord` in code, relationships, policies, services, tests, and Filament resources.

## Consequences

**Positive**

- Avoids a PHP reserved-word conflict.
- Keeps the database and domain vocabulary stable.
- Makes the model mapping explicit for future contributors.

**Negative**

- Code and documentation use slightly different names for the same concept.
- Developers must remember that `CaseRecord` represents a `Case`.

**Mitigations**

- Document the mapping in the domain model and this ADR.
- Keep the table name and public reference unchanged.
- Use consistent naming in case-related code and tests.

## Alternatives considered

- **Class named `Case`:** rejected because it conflicts with PHP syntax.
- **Rename the domain concept to `Investigation`:** rejected because the product and roadmap already use case terminology.
- **Name the class `FraudCase`:** viable, but `CaseRecord` better communicates persistence and avoids overloading the domain term.
