# Project Overview

## 1. Vision

FraudShield BD is a public-interest fraud prevention and investigation-support platform for Bangladesh. It gives people a trusted place to check a phone or mobile financial service (MFS) number before sending money, report an incident with usable evidence, and receive clear guidance. Authorized staff and partners get a structured, privacy-preserving workflow to review reports, identify patterns, and coordinate support.

The product is built around one rule: **help people act safely without turning allegations into accusations.** A report is a claim that must be reviewed. Verification is a process, not a verdict.

## 2. The problem

Fraud in Bangladesh frequently moves through phone calls, SMS, social media, and MFS accounts such as bKash and Nagad. Victims often:

- do not know where to report or what evidence to keep;
- lose critical evidence by deleting messages or changing devices;
- cannot tell whether a number has a pattern of reports;
- receive little feedback after reporting;
- face repeated contact from the same fraudster or network.

Investigators and support organizations face the opposite problem: reports arrive through unstructured channels, evidence is incomplete, and repeated numbers or accounts are hard to connect. Publishing raw allegations would create serious privacy and defamation risks.

## 3. Product principles

| Principle | What it means in practice |
| --- | --- |
| Safety before speed | Review before publishing any number status. |
| Dignity and privacy | Mask PII, minimize collection, protect evidence. |
| Bangla-first | Bangla is the default language; English is a complete alternative. |
| Clarity | Use plain language and explicit status labels. |
| Accountability | Audit every privileged action and every evidence access. |
| Human judgment | Rules can prioritize; humans decide. |
| No invented access | Telecom, MFS, and law-enforcement integrations are mocked until authorized. |
| Low-bandwidth friendly | Fast pages, small assets, mobile-first layouts. |

## 4. Who it serves

| Audience | Primary needs |
| --- | --- |
| Victims and concerned citizens | Check a number, report safely, keep evidence, know what to do next. |
| Registered users | Track reports, respond to requests, manage privacy. |
| Moderators | Triage reports, detect duplicates, request clarification, apply status. |
| Investigators | Build cases, link reports, review evidence, record outcomes. |
| Analysts | Identify patterns and produce aggregate intelligence. |
| Evidence officers | Preserve integrity, manage access, support legal requests. |
| Partner organizations | Submit or receive authorized, scoped information. |
| Content editors | Publish scam-awareness guidance in Bangla and English. |
| Auditors | Review access and decisions without changing operational data. |
| Administrators | Manage users, roles, configuration, and platform health. |

## 5. Scope

### In scope

- Public number lookup with reviewed status labels and privacy masking.
- Guided fraud reporting for guests and registered users.
- Private evidence upload, hashing, preview, and access control.
- Complaint references and status tracking.
- Case management for staff, including assignments, notes, and timelines.
- Pattern analysis across numbers, accounts, and reported modus operandi.
- Notifications (in-app and email; SMS mocked).
- Partner organization and API-client management with mock integrations.
- Bangladesh location reference data and privacy-reduced location insight.
- Bangla/English content management for awareness and help.
- Audit logging, RBAC, data governance, and operational tooling.

### Out of scope for the current delivery

- Real-time interception of calls, SMS, or financial transactions.
- Automated criminal accusations or automated public blocking.
- Real bKash, Nagad, telecom, bank, or law-enforcement API calls without written authorization.
- Storing full NID images or raw account credentials.
- Acting as a law-enforcement agency or providing legal advice.
- Payments, advertising, or monetization.
- Native mobile applications.

## 6. System context

```mermaid
flowchart LR
    Citizen[Citizen / victim] -->|Check, report, track| Platform[FraudShield BD]
    Staff[Moderator / investigator] -->|Review, investigate| Platform
    Analyst[Analyst] -->|Patterns, reports| Platform
    Auditor[Auditor] -->|Read-only review| Platform
    Partner[Authorized partner] -.->|Scoped API, mock first| Platform
    Platform -->|Email / in-app alerts| Citizen
    Platform -->|Mock only| External[MFS, telecom, law enforcement]
    Platform -->|Private storage| Evidence[(Evidence storage)]
    Platform -->|Reference data| Location[(Bangladesh locations)]
```

## 7. Success measures

These are product measures, not vanity metrics. Baselines will be recorded before launch.

| Measure | Target direction |
| --- | --- |
| Report completion rate | Increase after guided flow launch |
| Median time to first moderation decision | Decrease |
| Reports with usable evidence | Increase |
| Repeat-victim reports linked to an existing case | Increase |
| Public status correction requests resolved within SLA | ≥ 95% |
| Unauthorized evidence access incidents | Zero |
| Accessibility audit | WCAG 2.2 AA for public flows |
| Bangla coverage of public content | 100% of launch content |

## 8. Delivery approach

The platform is delivered in ten phases. Phases 1–5 are fully implemented and tested. Phases 6–10 are prepared with architecture, interfaces, documentation, and mock providers; real external integrations are gated behind explicit authorization and legal review.

See [ROADMAP.md](ROADMAP.md) for phase acceptance criteria.

## 9. Glossary

| Term | Meaning |
| --- | --- |
| **Report** | A user-submitted allegation of fraud. Not proof. |
| **Number** | A phone number or MFS number under review. |
| **Subject** | A number, account, or entity referenced by a report. |
| **Case** | A staff-owned investigation that may link multiple reports. |
| **Evidence** | A private file or record supporting a report or case. |
| **Status** | The reviewed public state of a number. |
| **Dispute** | A challenge to the accuracy of a report or public status. |
| **Partner** | An authorized organization with scoped access. |
| **PII** | Personally identifiable information. |
| **MFS** | Mobile financial service, such as bKash or Nagad. |
| **Modus operandi** | The pattern or method described in a report. |

## 10. Legal and ethical posture

FraudShield BD is not a court, regulator, or law-enforcement body. It supports reporting and authorized investigation. The platform must be reviewed against applicable Bangladeshi law, including the Cyber Security Act 2023 and any applicable data-protection rules, before public launch. Legal counsel should approve:

- public status wording and dispute procedures;
- retention and deletion schedules;
- partner data-sharing agreements;
- law-enforcement request handling;
- terms of service and privacy notice.

No feature may publish an accusation, expose private evidence, or share partner data without a documented legal basis and an audited approval.
