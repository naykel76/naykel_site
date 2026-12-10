# Route Builder

<p class="lead">Create page routes from navigation JSON and choose the view or
layout that displays each page.</p>

## Introduction

When you add a page to your site, it needs an address where people can visit it
and a link so they can find it. Gotime lets you define both in the same
navigation file, keeping your menu links and page routes together.

The [Nav component](../components/nav) uses that file to display the menu.
RouteBuilder reads the same entries to register the routes and connect each
address to a view or layout. You still create the page content yourself.

These navigation files live in `resources/navs/`. The example below uses
`nav-main`, which refers to `resources/navs/nav-main.json`. You can use an
existing file or create one following
[Nav JSON Configuration](nav-json-configuration).

## Basic Usage

By default, RouteBuilder renders a Blade view under `resources/views/`. The
route name determines both the page address and the view's location, with dots
becoming directory separators:

| Route name    | Page address   | Default Blade file                       |
| ------------- | -------------- | ---------------------------------------- |
| `about`       | `/about`       | `resources/views/about.blade.php`         |
| `pages.about` | `/pages/about` | `resources/views/pages/about.blade.php`   |
| `docs.about`  | `/docs/about`  | `resources/views/docs/about.blade.php`    |

There is no automatic `pages` prefix. These defaults apply when no `view`
override or layout is selected. For Markdown pages, see **Rendering Markdown
Files** below. For content stored elsewhere, see **Custom View Paths**.

Register a navigation file in `routes/web.php`:

```php +code
use Naykel\Gotime\RouteBuilder;

(new RouteBuilder('nav-main'))->create();
```

This reads `resources/navs/nav-main.json` and registers GET routes from its
menu groups. Groups such as `main` and `footer` organise links; they do not
add a URL prefix. RouteBuilder processes every group in the file.

For example, this entry creates a route named `about` at `/about` and displays
`resources/views/about.blade.php`:

```json +code
{
    "main": {
        "links": [
            {
                "name": "About",
                "route_name": "about"
            }
        ]
    }
}
```

Create the Blade page before visiting the route. With no RouteBuilder layout
selected, that page is responsible for using the application's page layout.

## Custom View Paths

To change the default view location, use the `view` property. This lets you
store a page somewhere other than the path derived from its route name.

For example, this keeps the address `/about` but loads
`resources/views/pages/about.blade.php`:

```json +code
{
    "name": "About",
    "route_name": "about",
    "view": "pages.about"
}
```

Use dot notation or a slash-separated path, without the file extension.

**Note:** When both `route_name` and `url` are provided, `route_name` takes
precedence. For example, `route_name: "about.team"` with `url: "/team"` still
creates `/about/team`. The `view` property changes the content location, not
that address.

## Using Layouts

Normally, RouteBuilder opens the Blade page directly. With a layout, it opens
that layout instead and passes it the content path. The layout loads and
displays the content, for example by rendering a Markdown file.

### Default Layout

Apply a layout to routes in a navigation file by passing it as the second
argument. Use the `gotime::` prefix for package layouts, or the view name for
a local layout.

This site's documentation uses a local layout:

```php +code
(new RouteBuilder('nav-gotime', 'components.layouts.docs'))->create();
```

This layout renders Markdown with navigation sidebars and a table of contents.
For Gotime's supplied Markdown layout, see **Rendering Markdown Files** below.

### Changing a Page's Layout

Use the `layout` property to select a different layout for a page:

```json +code
{
    "name": "Getting Started",
    "route_name": "notes.getting-started",
    "layout": "gotime::components.layouts.markdown"
}
```

This overrides the layout passed to RouteBuilder for that page. It also works
when no default layout has been set for the navigation file.

### Layout Data

The selected layout receives the content path as `$data['path']`. It must load
the content itself; RouteBuilder does not insert it automatically.

Two other values are available to the layout:

- `$data['filename']` contains the navigation filename without its extension.
- `$data['menus']` contains the names of the menu groups in that file.

The local docs layout uses these values for its sidebar menus. `layout_options`
is not supported by the current RouteBuilder.

## Rendering Markdown Files

Choose a layout that renders Markdown. For example, to use Gotime's supplied
Markdown page layout with `resources/navs/nav-pages.json`:

```php +code
(new RouteBuilder('nav-pages', 'gotime::components.layouts.markdown'))->create();
```

Create the content files using the same path mapping shown in Basic Usage,
but with the `.md` extension. A route named `notes.getting-started` loads
`resources/views/notes/getting-started.md`.

The package layout uses `x-gt-markdown` to render the file inside the page.
It does not include the local docs layout's navigation sidebar or request a
table of contents.

**Note:** Setting `type: md` does not select Markdown rendering. The chosen
page layout determines how the content is loaded.

The Markdown component also has its own `layout` property for the rendered
content inside the page. For those options, see [Markdown](../components/markdown).

## Excluding Routes

Use `exclude_route: true` when a link already has a route, for example when it
appears in more than one menu. This skips route creation for that entry:

```json +code
{
    "name": "About",
    "route_name": "about",
    "exclude_route": true
}
```

RouteBuilder does not remove duplicate route definitions automatically. Also
exclude external links from route generation; RouteBuilder creates local routes.

Menu `import` entries are skipped entirely, including their children. Register
the source navigation file separately when its entries need generated routes.
See [Nav JSON Configuration](nav-json-configuration) for menu imports.

## Nested Routes

Use `children` to group links under a parent. If the parent only opens a menu,
set `exclude_route: true` so it does not need its own page:

```json +code
{
    "name": "Notes",
    "exclude_route": true,
    "children": [
        {
            "name": "Getting Started",
            "route_name": "notes.getting-started"
        }
    ]
}
```

Put this entry in a menu group's `links` array. RouteBuilder skips the parent's
route and creates `/notes/getting-started` for the child. Without a selected
layout, that child loads `resources/views/notes/getting-started.blade.php`.

Each child's route name defines its complete address. It does not inherit a
URL prefix from the parent. RouteBuilder processes children recursively;
which levels appear in the menu depends on the Nav layout.

### Excluding Child Routes

Set `exclude_child_routes: true` on the parent to skip route creation for its
descendants. This is useful when the child links already have routes.

The parent's own route is still created unless `exclude_route` is also true.
Use both properties when neither the parent nor its children need generated routes.
