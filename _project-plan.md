# Naykel Project Plan (review)

## Current Position

The fresh application is set up and the first increment, the navbar and drawer,
is complete for its agreed site use. See [website status](_website-status.md).

The old skills and prompts review has been set aside. Revisit specific problems
if they arise during future work. No next website section has been selected.

## Project Goal

Rebuild the website one section at a time, using each section to review, refine, and validate the packages and libraries that support it.

Use Naykel as a practical development environment to regain control of unfinished work and bring its supporting packages up to date and into alignment through real use.

Develop and test a reusable website discovery, design and build process alongside this work. The process should support client discussions, recording answers and returning to unfinished work.

## Purpose and Audience (review)

The immediate purpose is to document existing work. The initial reader is the developer maintaining it, expanding to developers and clients who need reference documentation for sites built with these packages.

The first release is a working documentation site with content migrated incrementally. Business promotion is a longer-term goal.

## Functional Requirements (review)

Initial package scope is JTB and Gotime. Introduce other packages as needed.

The navbar is the first UI increment and is complete for the agreed use, including desktop navigation, dropdowns and a reusable drawer. The drawer keeps its toggle and content together and owns its open state. Account controls remain deferred.

Existing documentation, skills and guidelines are the foundation. Review, refine and migrate the relevant material as each feature is addressed, preserving the established documentation structure.

## Non-Functional Requirements (review)

Review these considerations against each feature's actual needs. Specific targets remain open.

- [ ] Agree responsive behaviour and mobile usability checks.
- [ ] Agree relevant accessibility and keyboard interaction checks.
- [ ] Identify performance expectations and appropriate checks.
- [ ] Identify reliability, error handling and browser compatibility needs.

## Development Approach (review)

The rebuild uses a fresh Laravel application in a separate directory and repository, with the existing site kept as a reference. Preserving the old repository history was not required.

Implementation drives package review. Review existing implementations before deciding what needs to be built. Reuse, refine and integrate what already exists.

A feature can be ready for the current site while broader package gaps remain explicitly tracked. Resolve blockers for the agreed site behaviour before moving on; package-wide completion is not a prerequisite.

### Application and Package Setup

- [x] Establish the fresh Laravel application. Laravel 13.38.0 and Boost 2.10.3 are installed.
- [x] Create the project tracking documents.
- [x] Add shared guidelines and skills under `.ai/` and configure them through Boost.
- [x] Install Gotime from the local development package and JTB 0.32.0.
- [x] Use Gotime and JTB together in the completed navbar/drawer increment.

The installed baseline is complete. A repeatable clean-install and guidance
refresh procedure has not been fully verified. That documentation work is
deferred until setup is revisited; it does not block the next website section.
Installation alone does not establish that the package installation guides have
been fully reviewed.

### Navbar Checklist

The navbar/drawer increment is closed for the agreed site use. Account controls
and active styling are separate outstanding work.

- [x] Integrate the basic navbar, logo/favicon, main links and desktop dropdown.
- [x] Use JTB's documented burger styling and a self-contained Gotime drawer.
- [x] Verify responsive behaviour and drawer opening, closing and keyboard focus.
- [x] Review the component architecture, nav configuration, nav component,
    design guide, drawer documentation and Alpine support article.
- [x] Provide the reusable navbar in Gotime and retain the application's local
    override for site-specific development.
- [x] Keep logo instances independent with unique SVG IDs and regression coverage.
- [ ] Resume login, registration and account controls when Nathan requests them.

The local navbar intentionally omits Sign In and shows the burger at every
screen size. Do not transfer these development choices to Gotime. Nathan owns
the active-styling changes. Broader package coverage remains in the package
status files; closing this site increment does not complete every package review.

### Feature Review Checklist (review)

Reuse this cycle for later features. The navbar checklist applies it to the first UI feature.

- [ ] Define the feature's required behaviour and acceptance criteria.
- [ ] Check the relevant existing styles, components, documentation and package status entries.
- [ ] Implement, integrate and test what the site needs.
- [ ] Review and migrate the applicable documentation alongside implementation.
- [ ] Confirm site readiness and record remaining package gaps in the existing status systems.

### Provisional Website Coverage (review)

Review these work areas as the site develops. They are coverage prompts, not approved features or a fixed build order after the navbar.

- [ ] Site layout and navigation. Identify the remaining structure and components needed for the documentation site.
- [ ] Documentation migration. Identify relevant existing material and migrate it incrementally into the established structure.
- [ ] Documentation access. Check how readers reach and navigate the migrated content, and identify any missing behaviour.
- [ ] Site verification. Check the integrated experience, links, content rendering and agreed quality requirements.
- [ ] Release and maintenance. Agree first-release readiness, deployment checks and how ongoing package and documentation changes will be maintained.

## Acceptance Criteria (review)

Specific feature criteria and release criteria remain to be agreed. Proposed readiness checks:

- [ ] The feature's agreed behaviour works on the site and passes the relevant checks.
- [ ] Applicable documentation reflects the verified implementation.
- [ ] Remaining gaps are recorded, with site blockers resolved and broader package work clearly distinguishable.
- [ ] Relevant package coverage has been confirmed before its status is updated.

## Out of Scope / Deferred Work (review)

Business promotion is deferred beyond the initial documentation release. Additional packages enter scope only as needed.

Record further deliberate exclusions as they are agreed. This checklist does not require every package capability or possible website use case to be completed.

## Tracking (review)

- **Project plan:** overall deliverables and build checklist.
- **Design brief:** selected website features; ticks mean wanted, not completed.
- **Website status:** features integrated and checked on this site.
- **Current task:** active work.
- **Project context:** durable decisions and important parked matters.
- **Todo:** future reminders, never an automatic work queue.
- **Package status boards:** implementation and documentation coverage, using each board's existing statuses.

Use the original [JTB status board](C:/Users/natha/sites/nk_jtb/docs/jtb-status.md) and [Gotime status board](C:/Users/natha/sites/naykel/resources/views/docs/gotime/gotime-status.md). Keep package coverage there rather than duplicating it in this plan.

Do not add or remove entries in the current task, project context or todo files without approval.

## Open Questions (review)

Resolve decisions one question at a time as the work reaches them.

- Remaining account controls and any later navbar requirements.
- Remaining site scope and priorities after the navbar.
- Package versions and update requirements.
- Measurable quality targets and first-release acceptance criteria.
- Timeline and release arrangements.
