# Overriding

<p class="lead">Replace Gotime views and layout pieces while keeping the behaviour you need.</p>

## Introduction

Gotime pages use three kinds of pieces.

- A **layout** is the whole page shell. Gotime supplies default layouts, and
  you can write your own.
- A **partial** is a piece a layout includes once, such as the navbar, head,
  main or footer. Gotime supplies a default for each, and you can replace any of
  them with your own file.
- A **component** is a piece you place yourself with a tag, such as
  `<x-gt-nav>`. You can place it as many times as you like.

## Layout Partials

### Using a Gotime Layout

When a Gotime layout suits you and you want to change one piece, create your own
file at the matching path. Gotime's default app layout includes the navbar with
`@includeFirst`, which checks your application before the package.

```html +code-blade
@includeFirst(['components.layouts.partials.navbar', 'gotime::components.layouts.partials.navbar'])
```

Create your own file at the first path and the layout picks it up.

```bash +code
resources/views/components/layouts/partials/navbar.blade.php
```

Your copy replaces the whole partial. Check it when you upgrade GoTime.

The layout cannot know whether you have created that file, so it needs the
fallback. Delete your file to go back to Gotime's. See
[Navbar](/docs/gotime/layouts/navbar) for its publish command.

### Writing Your Own Layout

Include your copy directly when the file exists at the chosen path.

```html +code-blade
@include('components.layouts.partials.navbar')
```

A direct `@include` fails if the file is missing. Use the `@includeFirst` lookup
shown above when you want a package fallback, including in your own layout.
