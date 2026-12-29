# Naykel development lifecycle

This is how Naykel plans and builds software, so it is always clear what happens
next.

The work runs in cycles within cycles. A project has a main cycle, and parts of
it, such as building a feature, branch off into smaller cycles of their own. Each
smaller cycle comes back to the main one. Start at whichever part the work needs.

## Documents

- **Plans**
  - [Naykel project plan](/design/02-naykel-project-plan)
  - [Feature plan](/design/templates/feature-plan-template)
- **How to**
  - [Creating a Naykel application](/design/03-creating-a-naykel-application)
  - [Database design](/design/04-workflows-and-prompts#database-design)
  - [Livewire index (review)](/design/04-workflows-and-prompts#livewire-index-review)

## Terms

- **Feature.** A part of the application, such as Users or Webinars.
- **Use case.** One thing someone does with a feature, such as an admin
  removing unverified users.
- **Task.** One small step in building a feature or a use case.

## Planning the project (review)

Complete the [project plan](/design/02-naykel-project-plan).

- [x] **Goal.** What you're building and why.
- [ ] **Features.** What it needs. See [Planning a feature](#planning-a-feature-review).

## Planning a feature (review)

Complete a [feature plan](/design/templates/feature-plan-template).

- [ ] **Goal.** What the feature is for.
- [ ] **Use cases.** What someone can do with it.
- [ ] **Functional requirements.** The rules the use cases don't cover.
- [ ] **Tasks.** The work to build it.

## Build the feature (review)

Work through the tasks one at a time, ticking each off.

## Review the feature (review)

Check the work and update any documentation it touched.

## Developing a use case (review)

A use case follows the same steps as a feature, using the same [feature plan template](/design/templates/feature-plan-template).
