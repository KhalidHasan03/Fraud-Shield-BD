# ADR 0003: Pest Version Constraint

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

The requested test stack was Pest 5. The environment runs PHP 8.2.4. Composer rejected Pest 4 and 5:

```text
pestphp/pest[v4.0.0, ..., v4.7.8] require php ^8.3.0
-> your php version (8.2.4) does not satisfy that requirement.
```

Pest 3 also conflicted with the initially installed PHPUnit 11.5.58 until PHPUnit was pinned.

## Decision

- Use **Pest 3.8.7** with **PHPUnit 11.5.56**.
- Pin both in `composer.json`/`composer.lock`.
- Document the constraint in the README and testing docs.
- Revisit when the runtime moves to PHP 8.3+.

## Consequences

**Positive**

- Tests run on the actual supported runtime.
- No unsafe PHP upgrade just to satisfy a test tool.
- Deterministic installs via lockfile.

**Negative**

- Some newer Pest features are unavailable.
- Upgrade work is deferred.

**Mitigations**

- Keep tests within Pest 3 features.
- Track the PHP upgrade as a separate decision.
- CI runs the pinned versions.

## Alternatives considered

- **Upgrade PHP to 8.3:** possible, but changes the supported runtime and needs broader verification.
- **Switch to PHPUnit only:** loses Pest ergonomics and planted test conventions.
- **Ignore constraints with `--ignore-platform-reqs`:** rejected; unsafe and misleading.
