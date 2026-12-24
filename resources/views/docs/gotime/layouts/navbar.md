# Navbar

<p class="lead">Add Gotime's responsive navbar to your layout.</p>

## Introduction

Gotime's default app layout already includes the navbar. To customise it, publish
the supplied partial, then edit your copy:

```bash +code
php artisan gotime:navbar
```

The default app layout automatically uses your published copy. Only custom
layouts need the include shown below.

## Basic Usage

Place the include where the navbar should appear. It displays the links from
`resources/navs/nav-main.json`. Set those up
first with [Nav JSON Configuration](/docs/gotime/core-concepts/nav-json-configuration).

```html +demo-folded
@includeFirst(['components.layouts.partials.navbar', 'gotime::components.layouts.partials.navbar'])
```

The navbar shows a dropdown menu from `md` up and a hamburger button that opens
the same links in a [drawer](/docs/gotime/components/drawer) on smaller screens.

## Customising

### Logo and Favicon

Create a `logo` component for `md` and above, and a `favicon` component for
smaller screens.

```bash +code
resources/views/components/
├── logo.blade.php
└── favicon.blade.php
```

Each appears only when its file exists. Neither automatically replaces the
other. Render `$attributes` on each component's outer element so the navbar's
visibility classes apply.

The logo also appears in the drawer header. Without it, the drawer shows
"Navigation".
