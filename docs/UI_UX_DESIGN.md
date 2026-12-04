# UI/UX Design

## 1. Design goals

- **Calm and credible.** Users are often frightened or rushed. The interface should reduce panic, not amplify it.
- **Bangla-first, not Bangla-only.** Bangla is the default; English is a complete alternative.
- **Mobile-first and low-bandwidth.** Most users arrive on Android phones with limited data.
- **Clear status language.** Never imply guilt; always explain what a status means.
- **Accessible.** WCAG 2.2 AA for public and staff flows.
- **Privacy-visible.** Users can see what will be shared and what stays private.

## 2. Brand and visual identity

| Token | Value | Use |
| --- | --- | --- |
| Navy 900 | `#0B1F3A` | Primary brand, headings, dark surfaces |
| Navy 800 | `#0F2747` | Secondary dark surface |
| Teal 600 | `#0EA5A4` | Primary action, focus, trust accents |
| Teal 500 | `#14B8A6` | Hover/active on dark |
| Surface | `#F7F9FC` | Page background |
| Ink | `#0B1F3A` | Body text on light |
| Amber | `#F59E0B` | Caution, unverified reports |
| Rose | `#E11D48` | Verified incident / urgent |
| Emerald | `#10B981` | Cleared / no reports (with caution) |
| Sky | `#0EA5E9` | Under review |

Typography:

- Bangla: **Noto Sans Bengali** (400/500/600/700).
- English and UI numerals: **Inter** (400/500/600/700).
- Base size 16px; line height 1.6 for body, 1.15–1.25 for display.
- Bangla numerals are used in Bangla-locale public dates and counts where it improves familiarity; machine identifiers (references, phone numbers) remain Latin digits.

Spacing: 4px base scale; page gutters 16/24/32px; max content width 1280px; prose width 65ch.

Shape: 12–16px radii for cards, 10–12px for inputs and buttons, 999px for pills. Shadows are soft and low-contrast; borders carry most separation.

Motion: 150–200ms ease-out for hover/focus; respect `prefers-reduced-motion`; no decorative animation that delays reading.

## 3. Status vocabulary

Public labels must be consistent across web, email, and API.

| Internal status | Bangla label | English label | Meaning | Color |
| --- | --- | --- | --- | --- |
| `unreviewed` | পর্যালোচনা হয়নি | Not reviewed | No reviewed public status yet | Neutral |
| `reported` | রিপোর্ট করা হয়েছে | Reported | Reviewed reports exist; not verified | Amber |
| `under_review` | পর্যালোচনাধীন | Under review | Investigation is active | Sky |
| `verified` | যাচাইকৃত ঘটনা | Verified incident | Reviewed and substantiated under policy | Rose |
| `disputed` | বিতর্কিত তথ্য | Disputed | Credible challenge is being handled | Purple |
| `cleared` | রিপোর্ট সমর্থিত নয় | Reports not substantiated | Available evidence did not substantiate reports | Emerald |
| `none` | কোনো রিপোর্ট নেই | No reports found | No reviewed reports; not a safety guarantee | Neutral |

Microcopy rules:

- Always pair a status with a one-sentence explanation.
- Never use “fraudster”, “criminal”, or “guilty” for a person or number in public UI.
- Use “reported number”, “reported account”, or “verified incident”.
- “No reports found” is followed by “This does not guarantee safety.”
- Report counts are shown as bands, never exact numbers.

## 4. Information architecture

```mermaid
flowchart TD
    Home[Home] --> Check[Check a number]
    Home --> Report[Report fraud]
    Home --> Learn[Learn]
    Home --> Help[Victim assistance]
    Home --> Track[Track complaint]
    Home --> Auth[Sign in / Register]
    Check --> Result[Status result]
    Result --> Report
    Result --> Learn
    Report --> Draft[Draft / autosave]
    Report --> Submitted[Confirmation + reference]
    Submitted --> Track
    Auth --> Dashboard[User dashboard]
    Dashboard --> MyReports[My reports]
    Dashboard --> MyCases[My cases]
    Dashboard --> Settings[Profile and privacy]
    Track --> CaseView[Report / case timeline]
    Staff[Staff panel] --> Queues[Moderation and case queues]
    Admin[Admin panel] --> AdminUsers[Users, roles, settings, audit]
```

## 5. Public page specifications

### Home

- Hero with one primary action: check a number.
- Secondary action: report fraud.
- Trust note: report = allegation; privacy protected.
- Status legend with plain-language explanations.
- Three capability cards: number intelligence, guided reporting, case tracking.
- Immediate-help section with four steps and a call to action.
- Footer with disclaimer, language, and staff sign-in.

### Number result

- Large, unambiguous status pill.
- Masked number and type.
- One-sentence explanation and “what to do next”.
- Report band and last reviewed date.
- “Report this number”, “Learn about this scam”, and “Dispute this information” links.
- Persistent disclaimer.
- No reporter names, narratives, exact counts, or evidence.

### Report wizard

Steps: safety notice → incident → subjects → evidence → contact → review → submit.

- Progress indicator with step names, not just numbers.
- Save-and-exit for authenticated users; local draft warning for guests.
- Inline validation with specific, human messages.
- Evidence upload: drag-and-drop plus camera/file picker; per-file progress; type/size guidance; remove before submit.
- Consent checkboxes are separate and unchecked by default.
- Review screen summarizes all data and links back to each step.
- Confirmation shows reference, next steps, tracking link, and privacy reminder.

### Track complaint

- Reference + contact verification or authenticated dashboard.
- Timeline with status, date, and plain-language explanation.
- Requests for information are prominent and actionable.
- No internal notes or other reporters’ data.
- Clear escalation/support link.

### Victim assistance

- “Do this now” checklist.
- Evidence preservation guidance.
- MFS provider contact guidance.
- Reporting options and what to expect.
- Printable summary.
- Mental-health and support resources, reviewed locally.

### Learn

- Scam type guides, prevention checklists, and reporting explainers.
- Bangla default with English switch.
- Search and categories.
- Content disclaimer: information, not legal advice.

## 6. Authenticated user area

- Dashboard: open reports, recent updates, action required, notification preferences.
- My reports: status, reference, last update, next step.
- My cases: only cases explicitly shared with the reporter; otherwise show report progress.
- Profile: name, contact, locale, password, 2FA later.
- Privacy: export, correction request, deactivation, communication preferences.
- Empty states explain what will appear and how to start.

## 7. Staff and admin panels (Filament)

- `/staff`: moderation queue, report review, number timeline, case workspace, evidence viewer, notifications.
- `/admin`: users, roles, organizations, partner clients, content, reference data, audit review, settings.
- Tables prioritize scannability: status badges, priority, age, assignee, quick filters.
- Destructive and status-changing actions require confirmation and a reason.
- Evidence preview opens in a controlled viewer with an access banner and audit notice.
- Sensitive fields are masked by default with a “reveal” action that is audited.
- Auditors see read-only tables and exports; no mutation actions.
- Keyboard-first navigation and visible focus states.

## 8. Forms and validation

- Labels above inputs; required fields marked; help text before errors.
- Errors appear next to the field and in a summary for long forms.
- Use input types and `inputmode` for phone numbers and amounts.
- Phone input accepts local and international formats; display the normalized masked value on review.
- Never lose user input on validation failure.
- Autosave drafts silently with a visible “saved” timestamp.
- Destructive actions require typed confirmation for high-risk operations.

## 9. Accessibility

- WCAG 2.2 AA: contrast, focus visible, keyboard operability, target size ≥ 44×44px, no color-only meaning.
- Semantic landmarks and headings; one `h1` per page.
- Form errors announced to screen readers; `aria-describedby` for help and errors.
- Status pills include text, not just color.
- Respect reduced motion and text zoom up to 200%.
- Language attributes switch correctly for Bangla/English content.
- Captions/transcripts for any video; alt text for informative images.
- Test with keyboard, screen reader, and mobile zoom before each phase release.

## 10. Dark mode and theming

- System preference by default; explicit toggle stored locally.
- No flash of incorrect theme: a small inline script sets the class before paint.
- Dark surfaces use navy 950/900; text uses navy 50/200; teal remains the action color.
- Contrast is verified in both themes.
- Filament panels follow a compatible palette but prioritize density and clarity.

## 11. Performance and resilience

- Server-rendered first paint; defer non-critical Livewire components.
- Compress and size images; use modern formats; set width/height to avoid layout shift.
- Keep public JS minimal; Alpine comes from Livewire, not a second import.
- Target LCP ≤ 2.5s on a mid-range Android device over 4G.
- Provide useful offline/error states; never show a blank screen.
- Forms tolerate retries and network interruptions; drafts persist.

## 12. Content and tone

- Plain language, short sentences, active voice.
- Bangla copy is written natively, not machine-translated at publish time.
- Avoid blame (“why did you…”) and fear tactics.
- Be explicit about uncertainty and next steps.
- Use consistent terms: রিপোর্ট, যাচাই, প্রমাণ, মামলা, সহায়তা.
- Include disclaimers where content could be mistaken for legal advice.

## 13. Design QA checklist

- [ ] Bangla and English both complete, no untranslated strings.
- [ ] Status wording matches the approved vocabulary.
- [ ] No PII or exact report counts in public UI.
- [ ] Keyboard-only flow works for search, report, and track.
- [ ] Focus states visible; contrast passes AA.
- [ ] 320px width layout has no horizontal scroll.
- [ ] Forms preserve input on error and show specific messages.
- [ ] Evidence upload explains limits and privacy.
- [ ] Dark mode has no unreadable combinations.
- [ ] Empty, loading, error, and success states exist.
- [ ] Reduced-motion preference respected.
- [ ] Public pages do not require JavaScript for core reading.
