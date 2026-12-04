# ADR 0011: Coarse Location Capture and Suppression

- **Status:** Accepted
- **Date:** 2026-12-02

## Context

Fraud reports benefit from regional patterns, but location data can re-identify reporters. The platform must never collect device GPS, precise addresses, or expose a district-level breakdown that could point to an individual report. Bangladesh administrative reference data (division, district, upazila) is public and stable enough to seed.

## Decision

- Seed bilingual `divisions`, `districts`, and `upazilas` reference tables idempotently from a versioned seeder.
- Store only optional `division_id` and `district_id` on reports; a district is the finest stored location.
- Derive the division from the district during submission so aggregates never depend on a separate free-text address.
- Never collect GPS, device location, or precise coordinates.
- Expose public insight only at division level and suppress groups smaller than `LOCATION_AGGREGATE_MINIMUM_GROUP_SIZE` (default 5).
- Keep the location insight and reference browser disabled by default behind `LOCATION_ENABLED`.
- Ignore the free-text report location field for public aggregates.

## Consequences

**Positive**

- Reporters can optionally provide a coarse region without revealing an exact address.
- Public aggregates cannot single out a small district or an individual report.
- Reference data and public labels are available in both Bangla and English.
- The scaffold needs no maps, geocoding, or external location service.

**Negative**

- District and upazila data is captured for operations but cannot appear in public aggregates.
- Reference data must be refreshed by seeding when administrative boundaries change.
- Very small divisions remain hidden until enough reports accumulate.

**Mitigations**

- Document the suppression threshold and privacy rules in the public view.
- Keep the feature flag off until the reference data and aggregate queries are reviewed.
- Test coarsening, suppression, and public privacy assertions as part of the quality gate.

## Alternatives considered

- **GPS or precise address capture:** rejected because it creates re-identification and safety risk.
- **Public district-level aggregates:** rejected because small districts can identify individual reports.
- **Free-text location aggregation:** rejected because it is inconsistent and may contain precise addresses.
- **Runtime geocoding service:** rejected for this phase because it adds external dependencies and data exposure.
