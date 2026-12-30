# Current Task

## Goal

Build my [development lifecycle](resources/views/design/01-naykel-development-lifecycle.md)
by working through it for real: planning, building features and a website, and
updating docs and libraries as I go.

The end result is a complete set of docs I follow when building, so I never have
to stop and work out what's next. Later, they become checklist templates I can
hand to clients.

## Picking up from here

**Now.** Work on filtering in Gotime and prove it on Naykel’s Widget page.
The status filter already works.

**Next**

- Move the remaining sections from
  [filtering to migrate](resources/views/docs/gotime/guides/filtering-to-migrate.md)
  into [how-tos](resources/views/docs/gotime/guides/filtering-how-tos.md).
- Add See Also to getting started.
- Fix the trait: `'0'` clears a filter, clearing a date range leaves its column,
  removing one filter keeps the page, and the old custom range comment.
- Run the filtering and Widget tests.
- Sync the docs rule changes and commit all three repos.

**Planning chain**

[Naykel development lifecycle](resources/views/design/01-naykel-development-lifecycle.md)
→ [Naykel project plan](resources/views/design/02-naykel-project-plan.md)
→ [Livewire index feature plan](resources/views/design/feature-plan-livewire-index.md)
→ [Filtering feature plan](resources/views/design/filtering-plan.md)

## Features

1. Development lifecycle guide
2. Project plan template
3. Feature plan template

**The process is what matters.** Filtering, search or sorting are only things to
work through it with.

## Where we're up to: filtering

Working through the [filtering plan](resources/views/design/filtering-plan.md),
using the Widget page to prove each part.

**Done**

- Status filter on the Widget page, with active highlighting and Clear.
- `Filterable` only filters columns listed in `$filterableFields`.
- [Filtering getting started](resources/views/docs/gotime/guides/filtering-getting-started.md)
  is reviewed.
- Docs layout agreed: getting started, how-tos, and the trait doc as the API.
