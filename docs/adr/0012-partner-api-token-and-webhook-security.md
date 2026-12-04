# ADR 0012: Partner API Tokens, Idempotency, and Signed Webhooks

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

FraudShield BD needs a partner-facing HTTP surface for authorized organizations, but no real MFS, telecom, bank, or law-enforcement access is authorized yet. Partner requests can create or change reports and referrals, so authentication, scoping, replay protection, and audit must be designed before any real integration is enabled.

## Decision

- Model partner access as a separate `PartnerClient`, not a platform user.
- Issue one Laravel Sanctum personal access token per client. Store only a SHA-256 hash on the client; show the plaintext token once.
- Map partner scopes directly to token abilities. No wildcard scopes are issued.
- Keep the partner API disabled by default with `PARTNERS_ENABLED=false`.
- Require `Idempotency-Key` on writes. Store the key, request hash, status, and safe response body in `partner_operations`; same key plus a different payload returns `409 conflict`.
- Audit partner requests with method, path, status, request ID, IP, and client. Do not store request bodies.
- Sign outbound webhooks with `HMAC-SHA256(timestamp + "." + raw_body, secret)` and reject timestamps outside a five-minute window.
- Include an `X-FraudShield-Delivery` ULID so consumers can deduplicate deliveries.
- Use deterministic mock adapters and a mock webhook transport by default.
- Allow real integrations only when all of these are true: the real-integration flag is on, mock-only mode is off, and an authorized `integration_authorizations` record exists.

## Consequences

**Positive**

- Partner credentials are scoped, revocable, and independent from staff accounts.
- Retries are safe and duplicate writes are detectable.
- Webhook consumers can verify authenticity and reject stale deliveries.
- No accidental calls to real external systems.
- Partner request logs contain useful operational data without report bodies or evidence.

**Negative**

- Mock adapters can drift from real provider behavior.
- Idempotency records and webhook delivery rows require retention housekeeping.
- Real integration approval remains a manual governance step.

## Alternatives considered

- **Reuse staff users for partners:** rejected; mixes platform and organization authority.
- **Allow optional idempotency:** rejected; retries would create duplicate reports or referral responses.
- **Trust unsigned webhooks:** rejected; spoofing and replay risk.
- **Call real sandbox APIs now:** rejected until written authorization and privacy review exist.
