# ADR 0007: Mock-First External Integrations

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

FraudShield BD may eventually work with MFS providers, telecom operators, banks, NGOs, and law enforcement. None of those integrations are authorized yet. Building against imagined APIs would create false expectations and security risk.

## Decision

- Define **contracts** for external capabilities.
- Provide **deterministic mock adapters** for local development, tests, and demos.
- Gate real integrations behind:
  1. a written authorization/agreement record;
  2. explicit configuration;
  3. a security and privacy review;
  4. audited enablement.
- Feature flags default **off**.
- Tests never call real external services.
- Partner-facing APIs use scoped tokens, rate limits, and signed webhooks.

## Consequences

**Positive**

- No accidental real-world actions or data sharing.
- Testable, predictable development.
- Clear path to enable integrations later.
- Honest product claims.

**Negative**

- Mocks can drift from real provider behavior.
- Some integration work is deferred.
- Stakeholders may expect faster connectivity than is appropriate.

**Mitigations**

- Contract tests and adapter interfaces.
- Documented integration readiness checklist.
- Explicit "mock only" labels in admin UI.

## Alternatives considered

- **Build against public guesses:** rejected; risky and misleading.
- **Skip integration design entirely:** rejected; would cause rework.
- **Use real sandbox credentials now:** deferred until authorization and legal review.
