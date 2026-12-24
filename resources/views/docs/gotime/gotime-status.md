# Gotime Status

<p class="lead">What Gotime covers, at a glance.</p>

## Status Key

| Label    | Meaning                                |
| -------- | -------------------------------------- |
| `✅`     | Confirmed against source and documented |
| `review` | Documented, not yet confirmed           |
| `n/a`    | Not needed                             |
| blank    | Not started                            |

Status tracks review and documentation coverage. A blank does not mean the
component has not been implemented.

## Navigation

| Component or composition | Status |
| ------------------------ | ------ |
| Navbar                   | ✅     |
| Menu                     | review |
| Dropdown menu            | review |
| Collapsible menu         |        |
| Drawer                   | ✅     |
| RouteBuilder             | ✅     |

## Supporting Components

| Component     | Status |
| ------------- | ------ |
| Button        |        |
| Icon label    |        |
| Chevron toggle |       |
| Markdown      | review |

## Documentation Files

Tracks each Gotime doc in this application. A doc is confirmed when all its
`(review)` headings are cleared.

| File                                      | Status | Notes                                                        |
| ----------------------------------------- | ------ | ------------------------------------------------------------ |
| `installation.md`                          |        | Carried over with the install; not reviewed here             |
| `core-concepts/component-architecture.md`  | ✅     | Pattern, example, file structure and registration confirmed against the button source |
| [Nav component](components/nav.md) | ✅ | Documentation confirmed, including dropdown navbar composition, publishing and local layout selection. |
| [Drawer](components/drawer.md) | ✅ | Toggle slot, header/footer, mobile navbar composition and base layout confirmed against source and verified drawer behaviour. |
| [Nav JSON configuration](core-concepts/nav-json-configuration.md) | ✅     | Properties, nesting and import behaviour confirmed against NavDTO, NavItemDTO, RouteDTO, RouteBuilder and the nav templates. |
| [Nav design guide](guides/nav-design-guide.md) | ✅ | Custom layout walkthrough, child menus, dropdown navbar composition, icons and permissions confirmed. |
| [RouteBuilder](core-concepts/route-builder.md) | ✅ | Confirmed against RouteBuilder, RouteDTO and the current layouts. Defaults, custom views, layouts, Markdown and route exclusions reviewed and approved. |
| [Overriding](core-concepts/overriding.md) | ✅ | Introduction and layout partial overrides confirmed. |
| [Navbar](layouts/navbar.md) | ✅ | Introduction, Basic Usage, and logo and favicon customisation confirmed. |
| [Markdown](components/markdown.md) | review | Migrated from the old site; file sources, layouts and rendering await review. |
| [Nav from JSON](guides/nav-from-json.md) | ✅ | JSON navigation, route registration, menu rendering, nested menus and imports reviewed and accepted. |
| [Markdown and code rendering](markdown-and-content/markdown-and-code-rendering.md) | review | Migrated from the old site; code modes and examples await review. |
| [Markdown containers](markdown-and-content/markdown-containers.md) | review | Migrated with the linked rendering documentation; awaiting review. |

