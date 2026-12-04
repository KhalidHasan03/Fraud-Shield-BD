# Database Design

## 1. Conventions

- **Engine:** InnoDB, MySQL 8.4 LTS, `utf8mb4` / `utf8mb4_unicode_ci`.
- **IDs:** `bigint unsigned` auto-increment primary keys internally. Public-facing references use ULIDs (`public_id`) or formatted numbers.
- **Time:** all timestamps stored in UTC; rendered in `Asia/Dhaka`.
- **Money:** store exact amounts only when necessary; prefer `amount_band` enums to reduce sensitive precision. When exact amounts are stored, use `decimal(12,2)` and never floats.
- **Soft deletes:** only where recovery or audit requires it (`reports`, `cases`, `articles`, `organizations`). Evidence uses explicit status, not soft delete.
- **JSON:** used for flexible metadata, never for data that needs relational constraints.
- **Foreign keys:** enforced. Cross-module FKs are allowed for integrity; writes still go through the owning module.
- **Indexes:** every lookup path used by public search, moderation queues, and audit review is indexed.
- **Migrations:** module migrations live in `app/Modules/<Module>/database/migrations` and are loaded by the module provider. Shared/framework migrations stay in `database/migrations`.
- **Seeding:** reference data (roles, permissions, locations, content categories) is idempotent.

## 2. Entity relationship overview

```mermaid
erDiagram
    USERS ||--o{ REPORTS : submits
    USERS ||--o{ ORGANIZATION_MEMBERS : joins
    ORGANIZATIONS ||--o{ ORGANIZATION_MEMBERS : has
    ORGANIZATIONS ||--o{ PARTNER_CLIENTS : owns
    REPORTS ||--o{ REPORT_STATUS_HISTORY : has
    REPORTS ||--o{ REPORT_MESSAGES : has
    REPORTS }o--o{ NUMBERS : references
    REPORTS }o--o{ CASES : linked
    REPORTS ||--o{ EVIDENCE : attaches
    CASES ||--o{ EVIDENCE : attaches
    CASES ||--o{ CASE_NOTES : has
    CASES ||--o{ CASE_TIMELINE : has
    CASES ||--o{ CASE_TASKS : has
    CASES }o--o{ USERS : assigned
    NUMBERS ||--o{ NUMBER_ALIASES : has
    NUMBERS ||--o{ NUMBER_STATUS_HISTORY : has
    NUMBERS ||--o{ RISK_SIGNALS : receives
    DISPUTES }o--|| NUMBERS : challenges
    DISPUTES }o--|| REPORTS : challenges
    ARTICLES ||--o{ ARTICLE_VERSIONS : versions
    AUDIT_EVENTS }o--|| USERS : actor
```

## 3. Identity and access

### `users`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `name` | varchar(120) | |
| `email` | varchar(255) unique | stored lowercase |
| `email_verified_at` | timestamp null | |
| `password` | varchar(255) | bcrypt/argon2id hash |
| `locale` | varchar(5) | `bn` default |
| `timezone` | varchar(64) | `Asia/Dhaka` default |
| `status` | varchar(20) | `active`, `suspended`, `deactivated` |
| `last_login_at` | timestamp null | |
| `two_factor_secret` | text null encrypted | Phase 9 |
| `two_factor_confirmed_at` | timestamp null | Phase 9 |
| `remember_token` | varchar(100) null | |
| `created_at`, `updated_at` | timestamps | |
| `deleted_at` | timestamp null | anonymization pending |

Indexes: `email` unique, `public_id` unique, `status`, `created_at`.

### Framework tables

- `password_reset_tokens` (email PK, token hash, created_at)
- `sessions` (id PK, user_id, ip_address, user_agent, payload, last_activity)
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`

### Spatie permission tables

`permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions` with `team_id` disabled. Roles are seeded; permissions follow `module.action`.

## 4. Organizations

### `organizations`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `name` | varchar(180) | |
| `slug` | varchar(180) unique | |
| `type` | varchar(30) | `mfs`, `telecom`, `bank`, `law_enforcement`, `ngo`, `government`, `other` |
| `status` | varchar(20) | `pending`, `verified`, `suspended`, `archived` |
| `registration_number` | varchar(120) null | |
| `website` | varchar(255) null | |
| `contact_email` | varchar(255) null | |
| `contact_phone` | varchar(30) null | |
| `agreement_reference` | varchar(120) null | |
| `verified_at` | timestamp null | |
| `metadata` | json null | non-sensitive |
| `created_at`, `updated_at`, `deleted_at` | | |

### `organization_members`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `organization_id` | FK organizations | cascade |
| `user_id` | FK users | cascade |
| `role` | varchar(30) | `org_admin`, `org_member`, `org_analyst` |
| `status` | varchar(20) | `invited`, `active`, `revoked` |
| `invited_by` | FK users null | |
| `joined_at` | timestamp null | |

Unique: `(organization_id, user_id)`.

## 5. Numbers

### `numbers`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `canonical` | varchar(20) unique | E.164, e.g. `+88017XXXXXXXX` |
| `mfs_canonical` | varchar(20) unique null | normalized 11-digit MFS form |
| `type` | varchar(20) | `mobile`, `mfs`, `landline`, `unknown` |
| `operator` | varchar(60) null | reference data only |
| `status` | varchar(20) | `unreviewed`, `reported`, `under_review`, `verified`, `disputed`, `cleared` |
| `status_reason` | text null | internal only |
| `report_count_cached` | unsigned int default 0 | reviewed reports |
| `first_reported_at` | timestamp null | |
| `last_reported_at` | timestamp null | |
| `public_status_updated_at` | timestamp null | |
| `last_reviewed_at` | timestamp null | |
| `created_at`, `updated_at` | | |

Indexes: `canonical` unique, `mfs_canonical` unique, `status`, `last_reported_at`.

### `number_aliases`

`id`, `number_id` FK, `alias` varchar(32), `alias_type` (`country_code`, `local`, `formatted`), `created_at`. Unique `(number_id, alias)`.

### `number_status_history`

`id`, `number_id` FK, `from_status`, `to_status`, `reason`, `actor_id` FK users null, `report_id` FK reports null, `created_at`. Append-only. Index `(number_id, created_at)`.

## 6. Reporting

### `reports`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `reference` | varchar(20) unique | `FS-R-YYYY-XXXXXX` |
| `reporter_id` | FK users null | null for guest |
| `guest_contact_hash` | varchar(64) null | hashed contact for guests |
| `guest_contact_verified_at` | timestamp null | |
| `status` | varchar(20) | see state machine |
| `incident_type` | varchar(40) | e.g. `fake_buyer`, `otp_theft` |
| `channel` | varchar(30) | `call`, `sms`, `social`, `app`, `other` |
| `occurred_at` | timestamp | not future |
| `amount_band` | varchar(20) null | enum band |
| `division_id` | FK divisions null | coarsened |
| `district_id` | FK districts null | coarsened |
| `description` | text | incident narrative |
| `consent_public_summary` | boolean default false | explicit consent |
| `idempotency_key` | varchar(64) unique | per reporter |
| `submitted_at` | timestamp null | |
| `reviewed_at` | timestamp null | |
| `reviewed_by` | FK users null | |
| `created_at`, `updated_at`, `deleted_at` | | |

Indexes: `reference` unique, `idempotency_key` unique, `(status, created_at)`, `(reporter_id, created_at)`, `occurred_at`, `incident_type`.

### `report_numbers`

`id`, `report_id` FK, `number_id` FK, `relation` (`fraudster`, `victim`, `witness`, `other`), `created_at`. Unique `(report_id, number_id, relation)`.

### `report_accounts`

For non-number accounts (bank account, social handle) when needed: `id`, `report_id`, `type`, `value_masked`, `value_hash`, `created_at`. Raw values are avoided unless legally necessary.

### `report_status_history`

`id`, `report_id`, `from_status`, `to_status`, `reason`, `actor_id`, `created_at`. Append-only.

### `report_messages`

`id`, `report_id`, `sender_type` (`reporter`, `staff`, `system`), `sender_id` null, `body` text, `visible_to_reporter` boolean, `created_at`. No evidence inline.

### `disputes`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `number_id` | FK numbers null | |
| `report_id` | FK reports null | |
| `raised_by` | FK users null | |
| `contact_hash` | varchar(64) | |
| `status` | varchar(20) | `open`, `investigating`, `upheld`, `partially_upheld`, `rejected`, `withdrawn` |
| `reason` | text | |
| `resolution` | text null | |
| `resolved_by` | FK users null | |
| `resolved_at` | timestamp null | |

Constraint: at least one of `number_id` or `report_id` must be set.

## 7. Evidence

### `evidence`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `attachable_type` | varchar(40) | `report` or `case` |
| `attachable_id` | bigint | |
| `uploaded_by` | FK users null | |
| `original_name` | varchar(255) | sanitized |
| `mime_type` | varchar(100) | validated |
| `size_bytes` | unsigned bigint | |
| `sha256` | char(64) | integrity |
| `disk` | varchar(40) | private disk |
| `path` | varchar(500) | private path |
| `thumbnail_path` | varchar(500) null | |
| `status` | varchar(20) | `pending`, `stored`, `quarantined`, `rejected`, `deleted` |
| `retention_until` | date null | |
| `legal_hold` | boolean default false | |
| `metadata` | json null | dimensions, scan result (non-sensitive) |

Indexes: `(attachable_type, attachable_id)`, `sha256`, `status`, `retention_until`.

### `evidence_access_logs`

`id`, `evidence_id`, `user_id` null, `action` (`view`, `download`, `delete`, `export`), `ip_address`, `user_agent`, `created_at`. Append-only.

## 8. Cases

### `cases`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `reference` | varchar(24) unique | `FS-C-YYYY-XXXXXX` |
| `title` | varchar(180) | |
| `summary` | text null | internal |
| `status` | varchar(24) | see state machine |
| `priority` | varchar(10) | `low`, `normal`, `high`, `critical` |
| `lead_investigator_id` | FK users null | |
| `opened_by` | FK users | |
| `opened_at` | timestamp | |
| `triaged_at` | timestamp null | |
| `resolved_at` | timestamp null | |
| `closed_at` | timestamp null | |
| `archived_at` | timestamp null | |
| `outcome` | varchar(40) null | |
| `closure_reason` | text null | |
| `created_at`, `updated_at`, `deleted_at` | | |

Indexes: `reference` unique, `(status, priority)`, `lead_investigator_id`, `opened_at`.

### Supporting tables

- `case_user`: `case_id`, `user_id`, `role` (`lead`, `investigator`, `analyst`, `observer`), `assigned_at`, `assigned_by`. Unique `(case_id, user_id)`.
- `case_report`: `case_id`, `report_id`, `linked_by`, `linked_at`, `reason` null. Unique `(case_id, report_id)`.
- `case_notes`: `id`, `case_id`, `author_id`, `body`, `visibility` (`case`, `lead_only`, `admin`), `created_at`, `updated_at`. Append-only via revisions if edited.
- `case_timeline`: `id`, `case_id`, `type`, `description`, `actor_id`, `metadata` json, `created_at`. Append-only.
- `case_tasks`: `id`, `case_id`, `title`, `description`, `assigned_to`, `due_at`, `status`, `completed_at`.
- `case_referrals`: `id`, `case_id`, `organization_id`, `status` (`draft`, `sent`, `acknowledged`, `closed`), `reference`, `sent_at`, `responded_at`, `summary`.
- `case_outcomes` optional history table if multiple outcomes are needed; the MVP stores the current outcome on `cases`.

## 9. Intelligence

- `intelligence_rules`: `key` unique, `name`, `description`, `severity`, `config` json, `enabled`, timestamps.
- `risk_signals`: `id`, `public_id`, `rule_key`, `subject_type`, `subject_id`, `severity`, `score`, `explanation`, `status` (`new`, `reviewing`, `confirmed`, `dismissed`), `reviewed_by`, `reviewed_at`, `review_reason`, `metadata` json, timestamps.
- `risk_signal_links`: `risk_signal_id`, `linkable_type`, `linkable_id`, `weight`, timestamps. Unique `(risk_signal_id, linkable_type, linkable_id)`.

Indexes: `(subject_type, subject_id)`, `(status, severity)`, `rule_key`, `created_at`, `(linkable_type, linkable_id)`.

Intelligence is disabled by default with `INTELLIGENCE_ENABLED=false`. Aggregate groups smaller than `INTELLIGENCE_MINIMUM_GROUP_SIZE` (default 5) are suppressed.

## 10. Location

- `divisions`: `id`, `name_bn`, `name_en`, `slug`, `code`.
- `districts`: `id`, `division_id`, `name_bn`, `name_en`, `slug`, `code`.
- `upazilas`: `id`, `district_id`, `name_bn`, `name_en`, `slug`, `code`.

Unique: `code`; index `division_id` and `district_id`. Reports store optional `division_id` and `district_id` (a district is the finest stored location). Location insight is disabled by default with `LOCATION_ENABLED=false`; public aggregates are division-level only and groups smaller than `LOCATION_AGGREGATE_MINIMUM_GROUP_SIZE` (default 5) are suppressed. No GPS or precise coordinates are stored.

## 11. Notifications

- Laravel `notifications` table for in-app notifications.
- `notification_preferences`: `user_id`, `channel`, `event`, `enabled`. Unique `(user_id, channel, event)`.
- `notification_deliveries`: `id`, `notification_id`, `channel`, `status`, `attempts`, `last_error` (redacted), `sent_at`.

## 12. Partners

Partner API is disabled by default with `PARTNERS_ENABLED=false`. Tokens are Sanctum personal access tokens; only a SHA-256 hash is stored on the client.

- `partner_clients`: `id`, `public_id`, `organization_id`, `name`, `token_hash`, `scopes` json, `ip_allowlist` json, `webhook_url`, encrypted `webhook_secret`, `rate_limit_per_minute`, `status` (`active`, `revoked`), `last_used_at`, `expires_at`, `created_by`, timestamps. Plain tokens are shown once and never stored.
- `partner_requests`: `id`, `partner_client_id`, `method`, `path`, `status_code`, `request_id`, `ip_address`, `idempotency_key`, `created_at`. No request bodies with PII.
- `partner_operations`: `id`, `partner_client_id`, `endpoint`, `idempotency_key`, `request_hash`, `response_body` json, `status_code`, timestamps. Unique `(partner_client_id, endpoint, idempotency_key)`; records expire from lookup after 24 hours.
- `webhook_deliveries`: `id`, `partner_client_id`, `delivery_id` ULID, `event`, `url`, `status` (`pending`, `delivered`, `failed`), `attempts`, `next_attempt_at`, `last_error`, `delivered_at`, timestamps. Payloads and secrets are not stored.
- `integration_authorizations`: `id`, `public_id`, `provider` (`mfs`, `telecom`, `bank`, `law_enforcement`), `organization_id`, `status` (`pending`, `authorized`, `revoked`), `authorization_reference`, `scopes` json, `notes`, `reviewed_at`, `authorized_by`, timestamps. Unique `(provider, authorization_reference)`.

Reports may reference `partner_client_id` and a partner `external_reference`. Case referrals may store the partner's `external_reference` for response reconciliation. Real adapters require an authorized record, `PARTNERS_REAL_INTEGRATIONS_ENABLED=true`, and `PARTNERS_MOCK_ONLY=false`.

## 13. Content

- `content_categories`: `id`, `slug` unique, `name_bn`, `name_en`, `sort_order`.
- `articles`: `id`, `public_id`, `category_id`, `slug`, `locale`, `title`, `summary`, `body`, `status`, `author_id`, `reviewer_id`, `published_at`, `seo_title`, `seo_description`, `created_at`, `updated_at`, `deleted_at`. Unique `(slug, locale)`.
- `article_versions`: `id`, `article_id`, `version`, `snapshot` json, `created_by`, `created_at`.

## 14. Audit

### `audit_events`

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `public_id` | char(26) unique | ULID |
| `actor_type` | varchar(20) | `user`, `system`, `partner` |
| `actor_id` | bigint null | |
| `action` | varchar(80) | e.g. `report.status_changed` |
| `target_type` | varchar(60) null | |
| `target_id` | bigint null | |
| `before` | json null | redacted |
| `after` | json null | redacted |
| `reason` | text null | |
| `ip_address` | varchar(45) null | |
| `user_agent` | varchar(255) null | |
| `correlation_id` | char(26) null | |
| `created_at` | timestamp | immutable |

Indexes: `(actor_type, actor_id)`, `(target_type, target_id)`, `action`, `created_at`.

No `updated_at`; application code must never update or delete audit events. Database user permissions should deny `UPDATE`/`DELETE` on this table in production if feasible.

## 15. Retention schedule

Defaults are configurable and require legal review before launch.

| Data | Retention |
| --- | --- |
| Draft reports | 90 days after last edit |
| Submitted reports | 7 years after closure, or legal requirement |
| Evidence | 7 years after case/report closure unless legal hold |
| Case records | 7 years after closure |
| Audit events | 7 years |
| Sessions | 30 days |
| In-app notifications | 12 months |
| Partner request logs | 12 months (no bodies) |
| Marketing/consent records | As required by law |
| Deactivated user PII | Anonymized after 30 days, except legal holds |

Deletion jobs must respect `legal_hold` and produce an audit event. Backups age out on a documented schedule.
