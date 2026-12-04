# Data Governance

## 1. Principles

- **Purpose limitation:** collect data for fraud reporting, victim support, investigation, and approved aggregate insight only.
- **Minimization:** if a field is not needed to review a report or support a victim, do not collect it.
- **Accuracy:** provide correction and dispute paths; do not publish unverified allegations.
- **Security:** protect identities and evidence with least privilege and audit.
- **Accountability:** document decisions, access, and retention actions.
- **Fairness:** no automated accusation; human review for public status.

## 2. Governance roles

| Role | Responsibility |
| --- | --- |
| Product owner | Approves data uses and feature scope |
| Privacy lead | Maintains notices, DPIA, rights workflow |
| Security lead | Controls, incident response, access review |
| Data steward | Retention, quality, reference data |
| Legal counsel | Lawful basis, partner agreements, requests |
| Auditors | Independent read-only review |

Small teams may combine roles, but approvals for sensitive actions must be recorded.

## 3. Data inventory

| Data set | Purpose | Classification | Retention | Sharing |
| --- | --- | --- | --- | --- |
| Account profile | Authentication, contact | Confidential | Account life + 30 days | No |
| Reporter identity | Follow-up, accountability | Restricted | Report retention | Need-to-know staff |
| Report narrative | Triage and investigation | Confidential | 7 years after closure | Authorized staff |
| Subject numbers | Public safety lookup | Public/Internal | Indefinite while relevant | Public masked status |
| Evidence | Verification | Restricted | 7 years or legal hold | Authorized staff; approved partners |
| Case records | Investigation | Restricted | 7 years after closure | Case members; approved legal requests |
| Dispute records | Fairness and correction | Confidential | 7 years | Authorized staff |
| Audit events | Accountability | Restricted | 7 years | Auditors, legal requests |
| Partner request logs | Abuse and audit | Internal | 12 months | Auditors |
| Content | Public education | Public | Until archived | Public |
| Location reference | Coarse geography | Public | Static | Public |
| Notifications | User updates | Confidential | 12 months | Recipient |

## 4. Lawful basis and consent

Before launch, legal counsel must confirm the lawful basis for each processing activity under applicable Bangladeshi law, including the Cyber Security Act 2023 and any data-protection legislation in force.

- Report submission requires an explicit privacy notice acknowledgement.
- Optional uses (for example de-identified awareness content) require separate, unbundled consent.
- Consent is recorded with version, timestamp, and locale; withdrawal is as easy as granting.
- Legal obligations and legitimate public-interest functions may provide alternative bases, but this must be documented, not assumed.

## 5. Children and vulnerable users

- The service is intended for users aged 18+; minors should use it with a guardian.
- Do not knowingly collect more data from minors than necessary.
- Support agents follow a safeguarding procedure for minors and vulnerable users.
- Content about self-harm or threats is escalated to a human reviewer.

## 6. Privacy impact assessments

A DPIA is required before:

- launching public number status;
- enabling partner data sharing;
- adding precise location or device data;
- introducing analytics that process identifiers;
- enabling real telecom/MFS integrations;
- exporting evidence for legal requests at scale.

The DPIA records purpose, necessity, risks, mitigations, and sign-off. Revisit when the feature changes.

## 7. Retention and deletion

- Follow the schedule in [DATABASE_DESIGN.md](DATABASE_DESIGN.md#15-retention-schedule).
- Legal holds override deletion; holds are recorded with a reason and owner.
- Deletion is audited and irreversible for evidence; database rows may be anonymized instead of hard-deleted where audit integrity requires it.
- Confirmed deletion requests deactivate the account immediately. `privacy:anonymize-due` runs daily, skips legal holds, and anonymizes deactivated accounts after `PRIVACY_ANONYMIZE_AFTER_DAYS` (default 30).
- Backups age out on a documented schedule; deletion from live systems does not instantly delete backups, and notices must say so.
- Retention and privacy jobs run daily and alert on failure.

## 8. Access and sharing

- Access is role-based, need-to-know, and audited.
- Partners receive the minimum fields under a written agreement and scoped tokens.
- No sale of personal data.
- Cross-border transfers require legal review and appropriate safeguards.
- Law-enforcement requests go through a documented verification and approval process.
- Aggregate statistics use small-cell suppression (minimum group size, for example 5) and avoid differencing attacks.

## 9. Data quality

- Validate numbers and dates at entry; normalize canonical values.
- Duplicate detection is assisted, with human confirmation.
- Correction requests are tracked and resolved within SLA.
- Public status includes a last-reviewed timestamp.
- Reference data (locations, operators) is versioned and reviewed.

## 10. Analytics and intelligence

- Prefer aggregate and de-identified data.
- Do not use report narratives for model training without explicit approval and a DPIA.
- Risk signals must be explainable and reviewed by a human.
- No automated public accusation, blocking, or case closure.
- Suppress small groups in dashboards and exports.
- Document metric definitions to prevent misleading conclusions.

## 11. Vendors and processors

- Maintain a vendor register: purpose, data categories, location, contract, security review.
- Require data-processing terms, breach notification, and subprocessor approval.
- Prefer providers with regional hosting where feasible.
- Review vendor security annually or on material change.
- No vendor receives evidence or reporter identity without explicit approval.

## 12. Breach response

Follow [SECURITY_PRIVACY.md](SECURITY_PRIVACY.md#13-incident-response). Additionally:

- Determine data categories and individuals affected.
- Assess risk of harm, including physical safety and reputational harm.
- Notify regulators and individuals as required by law.
- Preserve evidence and a decision log.
- Update the DPIA and controls after the incident.

## 13. User rights

| Right | How it is served |
| --- | --- |
| Access | Authenticated export of profile, reports, and case updates |
| Correction | Profile edit; dispute flow for public status; staff correction request |
| Deletion | Deactivation + retention-aware anonymization |
| Objection | Notification and optional-consent controls |
| Portability | Machine-readable export where feasible |
| Explanation | Plain-language status explanations and decision reasons |

Requests are verified to prevent account takeover. Response SLA is documented and monitored.

## 14. Training and review

- Staff complete privacy and security training before access.
- Quarterly access reviews for privileged roles.
- Annual policy review, or sooner after a material change or incident.
- Audit sample of evidence access and status changes each quarter.
- Public notices reviewed by legal counsel before launch and on material change.

## 15. Open items before launch

- [ ] Confirm lawful basis with Bangladeshi counsel.
- [ ] Finalize privacy notice, terms, and cookie policy.
- [ ] Approve retention schedule and legal-hold procedure.
- [ ] Sign partner data-sharing agreements.
- [ ] Complete DPIA for public status and partner sharing.
- [ ] Appoint a privacy lead and incident response owner.
- [ ] Test rights-request workflow end to end.
- [ ] Publish a transparent number-status methodology.
