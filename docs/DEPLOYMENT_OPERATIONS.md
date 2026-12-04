# Deployment and Operations

## 1. Environments

| Environment | Purpose | Data |
| --- | --- | --- |
| Local | Development and tests | Synthetic only |
| Staging | Release candidate, UAT, accessibility | Synthetic or anonymized |
| Production | Public service | Real data, strict controls |

Production data never flows to local. Staging uses synthetic data unless a formally approved, anonymized copy is created.

## 2. Runtime requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `intl` preferred
- Composer 2
- MySQL 8.4 LTS
- Node 22 + npm (build only)
- Nginx (or equivalent) + PHP-FPM
- Redis for cache/queues in production (optional but recommended)
- Private object storage (S3-compatible) for evidence
- SMTP/email provider
- TLS certificate and DNS
- Cron for Laravel scheduler

## 3. Topology

```mermaid
flowchart LR
    User[Users] --> Edge[CDN / WAF / TLS]
    Edge --> Web[Nginx + PHP-FPM]
    Web --> DB[(MySQL 8.4 primary)]
    DB --> Replica[(Read replica, optional)]
    Web --> Redis[(Redis cache/queue)]
    Web --> Store[(Private object storage)]
    Worker[Queue workers] --> DB
    Worker --> Redis
    Worker --> Store
    Cron[Scheduler] --> Web
    Web --> Mail[Email provider]
    Monitor[Monitoring + logs] --- Web
    Monitor --- Worker
    Monitor --- DB
```

## 4. Environment variables

Never commit real secrets. Required production values:

| Variable | Notes |
| --- | --- |
| `APP_ENV=production` | |
| `APP_DEBUG=false` | Must be false |
| `APP_URL=https://...` | HTTPS only |
| `APP_KEY` | Generated once; backed up securely |
| `DB_*` | Least-privilege app user; migrations may use a separate user |
| `SESSION_DRIVER` | `redis` or `database` |
| `CACHE_STORE` | `redis` recommended |
| `QUEUE_CONNECTION` | `redis` recommended |
| `FILESYSTEM_DISK` | `local` for app files |
| `EVIDENCE_DISK` | Private S3/object disk name |
| `EVIDENCE_MAX_KB` | Per-file limit, default 10240 |
| `RATE_LIMIT_SEARCH` | Public lookup limit |
| `MAIL_*` | Transactional email |
| `LOG_CHANNEL` | Structured logging |
| `TRUSTED_PROXIES` | Edge proxies only |
| `SESSION_SECURE_COOKIE=true` | HTTPS |
| `SESSION_SAME_SITE=lax` | Adjust only with review |

Optional:

- `SENTRY_DSN` or equivalent error tracking
- `AWS_*` or S3-compatible credentials with a private bucket
- `REDIS_*`
- `PARTNER_MOCKS_ENABLED=true` outside production only

## 5. Build and deploy

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan queue:restart
```

Deployment order:

1. Put the app in maintenance mode only if the release requires it.
2. Deploy code to a new release directory or container image.
3. Install dependencies and build assets.
4. Run backward-compatible migrations.
5. Warm caches.
6. Reload PHP-FPM and restart workers.
7. Run smoke tests: `/up`, home, login, a read-only staff page.
8. Exit maintenance mode.
9. Watch errors and queue depth for 30 minutes.

Migrations must be backward compatible for rolling deploys: add columns/tables first, deploy code, backfill, then remove old columns in a later release.

## 6. Storage

- Evidence uses a **private** bucket/disk. Public access is blocked.
- Serve evidence only through an authorization check and a short-lived signed URL (5 minutes or less).
- Enable versioning and server-side encryption where available.
- Lifecycle rules align with retention, but legal holds must be honored.
- Thumbnails, if generated, are also private.
- Never store evidence in `public/` or in the repository.

## 7. Queue and scheduler

- Workers: at least two processes for notifications and evidence post-processing.
- Use `--tries=3 --timeout=120 --max-time=3600` as a starting point; tune per job.
- Failed jobs are alerted and reviewed; no silent data loss.
- Scheduler runs every minute:
  - retention and cleanup jobs
  - notification retries
  - stale draft cleanup
  - partner webhook retries
  - audit integrity checks
  - privacy cooling-period anonymization (`privacy:anonymize-due`, daily 02:30)
- Use `withoutOverlapping()` and `onOneServer()` where needed.

## 8. Backups and restore

- **Database:** encrypted daily full backup plus point-in-time recovery if available. Retain 30 days minimum; longer for audit/legal needs.
- **Evidence:** object storage versioning and cross-region replication where feasible.
- **Secrets:** backed up in a secret manager, not in the database backup.
- Backups are access-logged and encrypted at rest and in transit.

Targets for the MVP restore drill:

| Scope | RPO | RTO |
| --- | --- | --- |
| Database | 15 minutes with PITR; 24 hours without | 4 hours |
| Evidence object storage | 1 hour | 8 hours |
| Full service | 24 hours | 8 hours |

Quarterly restore drill:

1. Restore the latest encrypted database backup into an isolated environment.
2. Restore a sample of evidence objects and verify checksums.
3. Boot the application against restored data and run `/up`, login, search, report view, and audit checks.
4. Record the last recoverable timestamp, restore duration, data gaps, and failures.
5. Confirm audit continuity and document any exceptions with owners and follow-up dates.
6. Update this runbook if the measured result misses an RTO/RPO target.

## 9. Monitoring and alerts

Health:

- `/up` for liveness.
- Queue depth and failed jobs.
- Database connections, slow queries, replication lag.
- Disk and object storage errors.
- 5xx rate, response time p95/p99.
- Login failures and 403 spikes.
- Evidence upload/download failures.
- Notification delivery failures.
- Certificate expiry.

Alert thresholds are documented and tuned after launch. On-call rotation and escalation paths are defined before public launch.

## 10. Security headers

At the edge or Nginx:

```text
Strict-Transport-Security: max-age=31536000; includeSubDomains
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(self), microphone=(), geolocation=()
X-Frame-Options: DENY (or CSP frame-ancestors)
Content-Security-Policy: default-src 'self'; ... (tested with Filament/Livewire)
```

CSP must be tested in staging; Filament and Livewire require specific directives. Do not ship a policy that breaks the admin panels.

## 11. Scaling

- Stateless web tier behind a load balancer.
- Sessions and cache in Redis.
- Evidence on object storage, not local disk, when running multiple web nodes.
- Queue workers scale independently.
- Read replicas for analytics only; writes go to the primary.
- Rate limiting at the edge and in the app.

## 12. Runbooks

### Deploy rollback

1. Stop new traffic or put up maintenance mode if data integrity is at risk.
2. Roll back code to the previous release.
3. Do **not** blindly roll back migrations; use a forward fix unless the migration is proven reversible and safe.
4. Restart queues and clear caches.
5. Verify `/up`, login, and a read-only staff page.
6. Record the incident and follow up.

### Queue backlog

1. Check failed jobs and worker logs.
2. Scale workers temporarily.
3. Retry failed jobs in batches after fixing the cause.
4. Confirm notifications and evidence processing catch up.

### Evidence storage outage

1. Keep report submission available as drafts if possible.
2. Show a clear retry message; do not mark uploads as stored.
3. Check credentials, bucket policy, and capacity.
4. Reconcile pending uploads after recovery; never lose metadata silently.

### Database failover

1. Promote the replica or restore from backup per the provider runbook.
2. Verify audit continuity and timestamps.
3. Run integrity checks on recent reports, evidence metadata, and cases.
4. Communicate status to staff.

### Secret rotation

1. Generate new secrets in the manager.
2. Deploy with overlap where supported (for example token rotation).
3. Revoke old secrets after verification.
4. Audit access during the rotation window.

### Suspected breach

Follow [SECURITY_PRIVACY.md](SECURITY_PRIVACY.md#13-incident-response). Preserve logs, contain access, and involve legal counsel.

### Incident response rehearsal

Run a tabletop exercise quarterly and after a material architecture change.

1. Choose one scenario: leaked evidence URL, stolen staff session, database corruption, or partner credential exposure.
2. Assign incident lead, comms owner, legal/privacy owner, and scribe.
3. Walk through detection, containment, evidence preservation, notification, and recovery.
4. Verify contact trees, escalation paths, and on-call coverage.
5. Record decisions, gaps, and owners in the incident log with follow-up dates.
6. Update this runbook, the DPIA, and controls where the exercise exposes a gap.

## 13. Release checklist

- [ ] Quality gate passes (Pint, Larastan, Pest, build, audit).
- [ ] Migrations reviewed for locking and backward compatibility.
- [ ] Environment variables set; no secrets in code.
- [ ] Evidence disk private; signed URLs verified.
- [ ] Queue workers restarted.
- [ ] Caches warmed.
- [ ] Smoke tests pass.
- [ ] Monitoring and alerts active.
- [ ] Rollback plan verified.
- [ ] Documentation and ADRs updated.
- [ ] Legal/privacy review completed for user-facing changes.
