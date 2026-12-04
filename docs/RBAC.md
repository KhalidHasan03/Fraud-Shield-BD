# Roles and Permissions (RBAC)

## 1. Model

- **Roles** are named bundles of permissions. Users can hold multiple roles.
- **Permissions** follow `module.action` and are seeded idempotently.
- **Policies** enforce permissions at the resource level; routes and panel access add a second check.
- **Default deny.** A route or action without a permission check is a bug.
- **Audit.** Role assignments, permission changes, and privileged actions are recorded.
- Partner organizations use **organization roles** in addition to platform roles; organization roles never grant platform-staff access.

## 2. Platform roles

| Role | Purpose | Panel |
| --- | --- | --- |
| `super_admin` | Break-glass platform ownership; not for daily work | Admin |
| `administrator` | Manage users, roles, organizations, settings | Admin |
| `partner_manager` | Onboard organizations, manage partner clients | Admin |
| `moderator` | Triage reports, request information, recommend status | Staff |
| `senior_moderator` | Second review, approve status changes, handle disputes | Staff |
| `investigator` | Work assigned cases, review linked evidence | Staff |
| `lead_investigator` | Own cases, assign collaborators, record outcomes | Staff |
| `analyst` | Review risk signals, produce aggregate insight | Staff |
| `evidence_officer` | Manage evidence integrity, quarantine, retention | Staff |
| `support_agent` | Handle reporter questions without evidence access | Staff |
| `content_editor` | Create and publish bilingual content | Staff |
| `auditor` | Read-only audit and export | Staff |

## 3. Organization roles

| Role | Grants |
| --- | --- |
| `org_admin` | Manage organization profile and members; request partner access |
| `org_member` | View organization profile; use approved partner tools |
| `org_analyst` | Read approved aggregate reports for the organization |

Organization roles do **not** grant access to `/staff` or `/admin`.

## 4. Permission groups

| Group | Permissions |
| --- | --- |
| `users` | `users.view`, `users.create`, `users.update`, `users.suspend`, `users.delete`, `users.export` |
| `roles` | `roles.view`, `roles.assign`, `roles.manage` |
| `organizations` | `organizations.view`, `organizations.create`, `organizations.verify`, `organizations.suspend`, `organizations.members` |
| `numbers` | `numbers.view`, `numbers.review`, `numbers.status.change`, `numbers.alias.manage`, `numbers.export` |
| `reports` | `reports.view`, `reports.triage`, `reports.request_info`, `reports.reject`, `reports.verify`, `reports.merge`, `reports.export` |
| `evidence` | `evidence.view`, `evidence.download`, `evidence.upload`, `evidence.quarantine`, `evidence.delete`, `evidence.export` |
| `cases` | `cases.view`, `cases.create`, `cases.assign`, `cases.note`, `cases.resolve`, `cases.close`, `cases.export`, `cases.archive` |
| `disputes` | `disputes.view`, `disputes.investigate`, `disputes.decide` |
| `intelligence` | `intelligence.view`, `intelligence.review`, `intelligence.rules.manage`, `intelligence.export` |
| `locations` | `locations.view`, `locations.manage` |
| `notifications` | `notifications.view`, `notifications.templates.manage` |
| `partners` | `partners.view`, `partners.clients.manage`, `partners.tokens.manage`, `partners.webhooks.manage`, `partners.requests.view` |
| `content` | `content.view`, `content.create`, `content.update`, `content.publish`, `content.archive` |
| `audit` | `audit.view`, `audit.export` |
| `settings` | `settings.view`, `settings.update`, `settings.integrations.manage` |

## 5. Permission matrix

Legend: **F** full, **R** read, **C** conditional (assigned/need-to-know), **—** none.

| Role | Users | Roles | Orgs | Numbers | Reports | Evidence | Cases | Disputes | Intel | Partners | Content | Audit | Settings |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `super_admin` | F | F | F | F | F | F | F | F | F | F | F | R | F |
| `administrator` | F | F | F | R | R | — | R | R | R | F | F | R | F |
| `partner_manager` | R | — | F | — | — | — | — | — | — | F | — | — | — |
| `moderator` | — | — | R | R | F | R | R | R | — | — | — | — | — |
| `senior_moderator` | R | — | R | F | F | C | R | F | R | — | — | — | — |
| `investigator` | R | — | R | R | C | C | F | R | R | — | — | — | — |
| `lead_investigator` | R | — | R | R | C | C | F | R | R | — | — | — | — |
| `analyst` | — | — | R | R | C | — | R | — | F | — | — | — | — |
| `evidence_officer` | — | — | — | R | R | F | R | — | — | — | — | R | — |
| `support_agent` | R | — | R | R | C | — | C | R | — | — | — | — | — |
| `content_editor` | — | — | — | — | — | — | — | — | — | — | F | — | — |
| `auditor` | R | R | R | R | R | R | R | R | R | R | R | R | R |
| `org_admin` | — | — | C | — | — | — | — | — | — | C | — | — | — |
| `org_member` | — | — | C | — | — | — | — | — | — | C | — | — | — |
| `org_analyst` | — | — | C | — | — | — | — | — | C | — | — | — | — |

Notes:

- `super_admin` cannot bypass audit, retention, or legal-hold rules.
- `administrator` has no evidence access by default; a break-glass reveal requires a reason and is audited.
- `analyst` sees de-identified or aggregate data by default; raw reports require a case assignment or explicit approval.
- `support_agent` can see report status and messages but not evidence.
- `auditor` is read-only everywhere; exports require `audit.export` and are logged.
- `evidence_officer` can manage evidence integrity but cannot change report or number status.

## 6. Panel access

| Panel | Allowed roles |
| --- | --- |
| `/staff` | `moderator`, `senior_moderator`, `investigator`, `lead_investigator`, `analyst`, `evidence_officer`, `support_agent`, `content_editor`, `auditor`, `super_admin` |
| `/admin` | `super_admin`, `administrator`, `partner_manager`, `auditor` |

Implementation (Phase 2):

- Users implement `FilamentUser` and `canAccessPanel(Panel $panel): bool`.
- Check panel access in the `User` model and in a panel middleware for defense in depth.
- Public registered users cannot access either panel.
- Suspended/deactivated users cannot access any panel, regardless of role.

## 7. Sensitive actions

These require an explicit reason, confirmation, and audit:

- Changing a number’s public status.
- Verifying or clearing a number.
- Closing a case or recording an outcome.
- Revealing masked PII.
- Exporting evidence or audit data.
- Creating/revoking partner tokens.
- Assigning or removing admin roles.
- Verifying or suspending an organization.
- Break-glass access.

## 8. Segregation of duties

- The person who recommends a public status cannot be the only approver; a second reviewer is required.
- Evidence officers manage integrity but do not decide report outcomes.
- Moderators triage but do not unilaterally verify patterns with major public impact.
- Administrators manage access but cannot silently read evidence.
- Auditors cannot mutate data.
- Partner managers can configure access but cannot use partner APIs on behalf of a partner.

## 9. Partner scopes

Partner API authorization is separate from platform roles. Scopes are granted per client and reviewed quarterly:

`numbers:read`, `reports:write`, `reports:read`, `cases:read`, `referrals:write`, `webhooks:manage`, `stats:read`.

No partner receives `evidence:*`, `audit:*`, or `users:*` scopes.

## 10. Implementation checklist

- [ ] Seed roles and permissions idempotently in a dedicated seeder.
- [ ] Register policies for every module model.
- [ ] Add `authorize()` calls to controllers, Livewire actions, and Filament actions.
- [ ] Add panel-access tests for every role and for users with no role.
- [ ] Add forbidden-path tests for IDOR and cross-report access.
- [ ] Add audit tests for role changes and sensitive actions.
- [ ] Reset the permission cache on deploy.
- [ ] Document emergency role changes and review them within 24 hours.
