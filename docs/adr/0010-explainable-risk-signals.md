# ADR 0010: Explainable Risk Signals

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

The platform needs an intelligence scaffold that can prioritize analyst work without implying guilt or publishing an accusation. Early rules must be understandable, deterministic, and testable. Machine learning and external data sources are out of scope for this phase.

## Decision

- Represent automated findings as `RiskSignal` records with rule key, subject, severity, score, explanation, status, and audit trail.
- Define a `RiskRule` contract and register deterministic mock rules through `RuleRegistry`.
- Keep intelligence disabled by default behind `INTELLIGENCE_ENABLED`.
- Require an analyst with `intelligence.review` to confirm or dismiss a signal with a reason.
- Never change a public number status from rule evaluation.
- Suppress aggregate groups smaller than `INTELLIGENCE_MINIMUM_GROUP_SIZE` (default 5).

## Consequences

**Positive**

- Signals are explainable and can be reviewed by a human before any operational use.
- Mock rules require no ML model, external API, or additional data collection.
- Review decisions and rule evaluations are audited.
- Small groups cannot be used to infer individual-level patterns.

**Negative**

- Early signals are coarse and intentionally conservative.
- Analysts must review signals before they influence investigations.
- Aggregate dashboards cannot show every small group.

**Mitigations**

- Document rule keys, explanations, and review reasons in the staff UI.
- Keep the feature flag off until rules are validated.
- Backend services enforce reasons and terminal review states in addition to UI checks.

## Alternatives considered

- **Automatic public status changes:** rejected because a rule is not a verdict.
- **Machine-learning scoring:** rejected for Phase 6 because it adds opacity, data needs, and external dependencies.
- **No aggregate suppression:** rejected because small groups can disclose individual patterns.
