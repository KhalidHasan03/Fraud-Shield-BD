# API Design

## 1. Status

Phase 8 implements the partner API scaffold under `/api/v1/partner`. The API is disabled by default with `PARTNERS_ENABLED=false`; mock-only mode is on by default.

Implemented:

- `GET /api/v1/partner/stats`
- `POST /api/v1/partner/reports`
- `GET /api/v1/partner/reports/{reference}`
- `GET /api/v1/partner/cases/{reference}`
- `POST /api/v1/partner/referrals/{reference}/responses`
- `POST /api/v1/partner/webhooks/test`

Public endpoints below remain the **planned contract** for later phases. Do not assume a public endpoint exists until its phase is complete.

## 2. Principles

- API-first only where a partner or integration needs it. The public website uses server-rendered routes, not a public JSON API.
- No public bulk search or enumeration endpoint.
- Versioned paths: `/api/v1`.
- JSON only; UTF-8.
- Stable, explicit field names; additive changes within a version.
- No raw PII or evidence URLs in responses.
- Every partner request is authenticated, scoped, rate-limited, and audited.
- Idempotency for writes.
- Errors are machine-readable and safe.

## 3. Authentication

### Partner clients

- Laravel Sanctum personal access tokens, one per partner client.
- Tokens are shown once, hashed at rest, rotatable, and revocable.
- Sent as `Authorization: Bearer <token>`.
- Token abilities map to scopes.
- Optional IP allowlist per client.

### Public/website

- Session cookies with CSRF protection.
- No public API tokens.
- Internal Livewire requests are protected by Laravel’s session and CSRF mechanisms.

## 4. Scopes

| Scope | Grants |
| --- | --- |
| `numbers:read` | Read masked number status for authorized use |
| `reports:write` | Submit a partner-originated report |
| `reports:read` | Read status of reports created by the same partner |
| `cases:read` | Read scoped case summaries |
| `referrals:write` | Respond to or update a referral |
| `webhooks:manage` | Manage webhook subscriptions |
| `stats:read` | Read approved aggregate statistics |

Scopes are granted per client and reviewed on a schedule. Wildcards are not used.

## 5. Conventions

### Headers

| Header | Direction | Purpose |
| --- | --- | --- |
| `Authorization: Bearer ...` | Request | Partner authentication |
| `X-Request-ID` | Request/Response | Correlation; generated if absent |
| `Idempotency-Key` | Request | Required for writes |
| `Accept: application/json` | Request | Required |
| `X-RateLimit-Limit`, `X-RateLimit-Remaining`, `X-RateLimit-Reset` | Response | Rate limit state |
| `Retry-After` | Response | Present on 429/503 |

### Pagination

Cursor-based for large collections; page-based only for small, stable lists.

```json
{
  "data": [],
  "meta": { "next_cursor": "eyJpZCI6MTIzfQ", "has_more": true },
  "links": { "next": "https://api.example.test/api/v1/...?cursor=..." }
}
```

### Errors

Use a consistent problem shape. Do not reveal internals.

```json
{
  "error": {
    "code": "validation_failed",
    "message": "The number field is invalid.",
    "request_id": "01JABCDEF...",
    "details": [
      { "field": "number", "issue": "invalid_format" }
    ]
  }
}
```

| Status | Code | Meaning |
| --- | --- | --- |
| 400 | `bad_request` | Malformed request |
| 401 | `unauthenticated` | Missing/invalid token |
| 403 | `forbidden` | Missing scope or policy denial |
| 404 | `not_found` | Resource not found or not visible |
| 409 | `conflict` | Duplicate/idempotency conflict |
| 422 | `validation_failed` | Valid syntax, invalid data |
| 429 | `rate_limited` | Too many requests |
| 500 | `server_error` | Unexpected failure |
| 503 | `unavailable` | Maintenance or dependency outage |

### Idempotency

- Required on `POST`, `PUT`, `PATCH` that create or transition state.
- Key is scoped to the authenticated client and endpoint.
- Same key + same payload returns the original response.
- Same key + different payload returns `409 conflict`.
- Keys expire after 24 hours.

## 6. Public endpoints (planned)

### `GET /api/v1/numbers/{number}`

Returns a privacy-masked public status. Behind strict rate limiting and abuse detection. Disabled by default until Phase 3 is approved.

**Response 200**

```json
{
  "data": {
    "number": "+88017XXXXXX42",
    "type": "mfs",
    "status": "reported",
    "status_label_bn": "রিপোর্ট করা হয়েছে",
    "status_label_en": "Reported",
    "report_band": "3-5",
    "last_reviewed_at": "2026-11-18T10:20:00Z",
    "disclaimer_bn": "রিপোর্ট একটি অভিযোগ, অপরাধের প্রমাণ নয়।",
    "disclaimer_en": "A report is an allegation, not proof of a crime."
  },
  "meta": { "request_id": "01JABCDEF..." }
}
```

Rules:

- Mask at least the middle digits.
- No reporter data, exact counts, evidence, or free-text narratives.
- `report_band` is one of `none`, `1-2`, `3-5`, `6-10`, `10+` after review.
- Status wording follows the approved public vocabulary.

### `GET /api/v1/content/articles`

Published Bangla/English content. Supports `locale`, `category`, `cursor`.

## 7. Partner endpoints (scaffold, disabled by default)

### `POST /api/v1/partner/reports`

Submit a partner-originated report.

Required scope: `reports:write`.

```json
{
  "incident_type": "fake_buyer",
  "channel": "call",
  "occurred_at": "2026-11-30T14:00:00+06:00",
  "amount_band": "5000-20000",
  "numbers": [
    { "value": "+88017XXXXXXXX", "relation": "fraudster" }
  ],
  "summary": "Caller claimed to be from a courier service and requested an advance payment.",
  "external_reference": "PARTNER-2026-000123",
  "consent_reference": "AGR-2026-014"
}
```

Response `201` returns a FraudShield reference and status. A partner report still enters moderation; it is not public automatically.

### `GET /api/v1/partner/reports/{reference}`

Required scope: `reports:read`. Only reports created by the same partner, with a restricted field set.

### `GET /api/v1/partner/cases/{reference}`

Required scope: `cases:read`. Returns a scoped summary: status, priority, linked report count, referral state. No internal notes, reporter identity, or evidence.

### `POST /api/v1/partner/referrals/{reference}/responses`

Required scope: `referrals:write`.

```json
{
  "status": "acknowledged",
  "summary": "Received; account review opened under ticket MFS-8891.",
  "external_reference": "MFS-8891"
}
```

### `GET /api/v1/partner/stats`

Required scope: `stats:read`. Aggregate, small-cell-suppressed statistics only.

## 8. Webhooks (signed, mock transport by default)

Partners can subscribe to approved events. Webhooks are signed and retried.

Events:

- `report.status_changed`
- `case.updated`
- `referral.requested`
- `referral.updated`

Headers:

```text
X-FraudShield-Event: report.status_changed
X-FraudShield-Delivery: 01JABCDELIVERY...
X-FraudShield-Timestamp: 1733000000
X-FraudShield-Signature: sha256=...
```

Signature is `HMAC-SHA256(timestamp + "." + raw_body, secret)`. Reject timestamps older than 5 minutes. Retry with exponential backoff for 24 hours. Consumers must deduplicate by delivery ID.

Payloads contain identifiers and minimal status metadata, never PII or evidence.

## 9. Rate limits

| Surface | Limit |
| --- | --- |
| Public number lookup | 10/min per IP, 60/hour per session |
| Partner reads | 120/min per client |
| Partner writes | 30/min per client |
| Webhook deliveries | Per partner agreement |
| Auth endpoints | 5/min per email+IP |

Limits are configurable and may be lowered during abuse. Return `429` with `Retry-After`.

## 10. Versioning and deprecation

- URL versioning: `/api/v1`.
- Additive fields are non-breaking.
- Removing or changing semantics requires `/api/v2`.
- Deprecations are announced at least 90 days ahead with `Deprecation` and `Sunset` headers.
- Partner clients are notified directly.

## 11. OpenAPI and testing

- OpenAPI 3.1 specification will live at `docs/openapi.yaml` once partner endpoints are implemented.
- Contract tests use fixtures and never call real partner systems.
- Every endpoint has tests for success, validation, authentication, scope denial, rate limiting, and idempotency.
- Mock adapters return deterministic responses and live under `app/Modules/Partners/Mocks`.

## 12. Non-goals

- Public bulk number lookup.
- Public case browsing.
- Anonymous partner access.
- File downloads through the API except explicitly approved, audited legal exports.
- Real-time transaction or telecom lookups.
