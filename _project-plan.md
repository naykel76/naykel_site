# Naykel Project Plan (review)

## Project Goal

- Rebuild the website one section at a time.
- Use each section to review, refine and validate the packages that support it.
- Use Naykel to regain control of unfinished work and bring its supporting
  packages up to date and into alignment through real use.
- Develop and test a reusable website discovery, design and build process. It
  should support client discussions, recording answers and returning to
  unfinished work. Client use comes later.

## Requirements (review)

Non-functional checks. Review against each section's needs. Targets are open.

- [ ] Agree responsive behaviour and mobile usability checks.
- [ ] Agree accessibility and keyboard interaction checks.
- [ ] Identify performance expectations and checks.
- [ ] Identify reliability, error handling and browser compatibility needs.

## Development Approach (review)

- Package scope is JTB and Gotime. Add other packages as needed.
- Existing documentation, skills and guidelines are the foundation. Review,
  refine and migrate them as each section is addressed, keeping the established
  documentation structure.
- Implementation drives package review. Review what exists before deciding what
  to build. Reuse, refine and integrate it.
- A section can be ready for the site while broader package gaps remain
  tracked. Resolve blockers for the agreed site behaviour before moving on.
  Package-wide completion is not a prerequisite.

### Section Cycle

Moved to the
[Naykel development lifecycle](resources/views/docs/naykel-development-lifecycle.md).

## Site Brief (review)

What the site should have. Answer each question, then select the features
required.

- **Wanted:** the site should have it.
- **Done:** built and checked on this site.
- Track outstanding library reviews in the relevant package status board.

### Navigation

**What type of navigation should the site have?**

**Answer:** Navbar.

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Branding / logo                         | ✅      | ✅    |
| Main navigation links                   | ✅      | ✅    |
| Dropdown menus                          | ✅      | ✅    |
| Mega menu                               |        |      |
| Login button                            | ✅      |      |
| Registration link                       | ✅      |      |
| Account menu                            | ✅      |      |
| Cart button                             |        |      |
| Search                                  |        |      |
| Theme switch                            |        |      |
| Burger menu button                      | ✅      | ✅    |
| Drawer navigation                       | ✅      | ✅    |
| Responsive layout and menu visibility   | ✅      | ✅    |
| Active link highlighting                |        |      |
| Sticky navbar                           |        |      |
| Announcement / top bar                  |        |      |
| Call-to-action button                   |        |      |
| Breadcrumbs                             |        |      |
| Sidebar navigation                      |        |      |
| Skip to content link                    |        |      |
| Back to top button                      |        |      |
| Other:                                  |        |      |

Notes:

- Login, registration and account controls remain wanted for later work.
- The local development navbar has no Sign In and always shows the burger.
  These are deliberate local choices, not Gotime defaults.
- Nathan is handling active styling.

### Layouts and Page Types

**Which page types and layouts does the site need?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Home page layout                        |        |      |
| Standard content page                   |        |      |
| Full-width / landing page               |        |      |
| Sidebar layout                          |        |      |
| Documentation layout                    |        |      |
| Blog / article layout                   |        |      |
| Listing / index page                    |        |      |
| Detail / single item page               |        |      |
| Account / dashboard layout              |        |      |
| Admin layout                            |        |      |
| Print styles                            |        |      |
| Other:                                  |        |      |

### Footer

**What should the footer contain?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Footer navigation links                 |        |      |
| Contact details                         |        |      |
| Social media links                      |        |      |
| Newsletter signup                       |        |      |
| Copyright notice                        |        |      |
| Legal links                             |        |      |
| Logo / short description                |        |      |
| Business hours / location               |        |      |
| Other:                                  |        |      |

### Home Page

**What sections should the home page have?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Hero section                            |        |      |
| Value proposition / intro               |        |      |
| Services or features overview           |        |      |
| Call to action                          |        |      |
| Testimonials                            |        |      |
| Client logos                            |        |      |
| Featured work / portfolio               |        |      |
| Latest posts                            |        |      |
| Statistics / key numbers                |        |      |
| FAQ                                     |        |      |
| Contact prompt                          |        |      |
| Other:                                  |        |      |

### Content

**What kinds of content will the site publish?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| About page                              |        |      |
| Services pages                          |        |      |
| Products pages                          |        |      |
| Portfolio / case studies                |        |      |
| Team / people                           |        |      |
| Testimonials page                       |        |      |
| FAQ page                                |        |      |
| Pricing page                            |        |      |
| Markdown-driven pages                   |        |      |
| Table of contents                       |        |      |
| Code blocks and demos                   |        |      |
| Content containers (notes, warnings)    |        |      |
| Other:                                  |        |      |

### Documentation

**Does the site need documentation, and how is it navigated?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Package documentation                   |        |      |
| Docs sidebar navigation                 |        |      |
| On-page table of contents               |        |      |
| Previous / next page links              |        |      |
| Version selector                        |        |      |
| Docs search                             |        |      |
| Edit on GitHub link                     |        |      |
| Copy code button                        |        |      |
| Other:                                  |        |      |

### Blog / News

**Does the site need a blog or news section?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Post listing                            |        |      |
| Single post page                        |        |      |
| Categories                              |        |      |
| Tags                                    |        |      |
| Author details                          |        |      |
| Published / updated dates               |        |      |
| Reading time                            |        |      |
| Related posts                           |        |      |
| Pagination                              |        |      |
| RSS feed                                |        |      |
| Comments                                |        |      |
| Social sharing                          |        |      |
| Other:                                  |        |      |

### Forms and Contact

**How do visitors get in touch?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Contact form                            |        |      |
| Enquiry / quote form                    |        |      |
| Booking / appointment form              |        |      |
| Newsletter signup form                  |        |      |
| File uploads                            |        |      |
| Spam protection                         |        |      |
| Form submission emails                  |        |      |
| Confirmation / thank-you page           |        |      |
| Map / location                          |        |      |
| Click-to-call / email links             |        |      |
| Other:                                  |        |      |

### Accounts and Authentication

**Do visitors need accounts?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Registration                            |        |      |
| Login                                   |        |      |
| Logout                                  |        |      |
| Password reset                          |        |      |
| Email verification                      |        |      |
| Remember me                             |        |      |
| Social login                            |        |      |
| Two-factor authentication               |        |      |
| Roles and permissions                   |        |      |
| Other:                                  |        |      |

### Interface Components

**Which shared UI components are needed?**

**Answer:**

| Feature                                 | Wanted | Done |
| --------------------------------------- | ------ | ---- |
| Buttons                                 |        |      |
| Cards                                   |        |      |
| Modals                                  |        |      |
| Drawers                                 |        |      |
| Tabs                                    |        |      |
| Accordions                              |        |      |
| Alerts / notices                        |        |      |
| Toast notifications                     |        |      |
| Tooltips                                |        |      |
| Badges                                  |        |      |
| Tables                                  |        |      |
| Pagination                              |        |      |
| Loading states                          |        |      |
| Empty states                            |        |      |
| Other:                                  |        |      |

## Build Progress (review)

### Application and Package Setup

- [x] Establish a fresh Laravel application (Laravel 13.38.0, Boost 2.10.3) in a
  separate directory and repository. The old site is kept as a reference. Its
  repository history is not preserved.
- [x] Create the project tracking documents.
- [x] Add shared guidelines and skills under `.ai/` and configure them through
  Boost.
- [x] Install Gotime from the local development package and JTB 0.32.0.
- [x] Use Gotime and JTB together in the navbar and drawer section.

Not yet done:

- A repeatable clean-install and guidance refresh procedure is not verified.
  Deferred until setup is revisited. It does not block the next section.
- Installing the packages does not mean their installation guides have been
  reviewed.

### Navbar and Drawer

- [x] Integrate the basic navbar, logo/favicon, main links and desktop dropdown.
- [x] Use JTB's documented burger styling and a self-contained Gotime drawer.
- [x] Verify responsive behaviour and drawer opening, closing and keyboard
  focus.
- [x] Review the component architecture, nav configuration, nav component,
  design guide, drawer documentation and Alpine support article.
- [x] Provide the reusable navbar in Gotime and keep the application's local
  override for site-specific development.
- [x] Keep logo instances independent with unique SVG IDs and regression
  coverage.
- [ ] Resume login, registration and account controls when Nathan requests them.

### Next Section

Not yet selected.

## Open Questions (review)

Resolve one at a time as the work reaches it.

- Remaining site parts and priorities after the navbar.
- Package versions and update requirements.
- Measurable quality targets and release acceptance criteria.
- Timeline and release arrangements.

## Tracking

| Document              | Holds                                                  |
| --------------------- | ------------------------------------------------------ |
| Project plan          | Goal, requirements, approach, site brief and progress  |
| Website status        | Features integrated and checked on this site           |
| Current task          | Active work                                            |
| Project context       | Durable decisions and important parked matters         |
| Todo                  | Future reminders, never an automatic work queue        |
| Package status boards | Package implementation and documentation coverage      |

- Package status boards: [JTB](C:/Users/natha/sites/nk_jtb/docs/jtb-status.md)
  and [Gotime](resources/views/docs/gotime/gotime-status.md). Use each board's
  existing statuses and keep package coverage there, not in this plan.
- Do not add or remove entries in the current task, project context or todo
  files without approval.
