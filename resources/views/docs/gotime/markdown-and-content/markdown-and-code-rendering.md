# Markdown and Code Rendering (review)

<p class="lead">Gotime extends CommonMark fenced code blocks so Markdown pages can render Blade
previews, syntax-highlighted source, collapsible source panels, and generated
HTML output.</p>

## Code Fence Syntax (review)

Put the language first, then add flags or attributes on the opening fence.

````markdown +code
```html +demo-folded class="bx" preview-class="grid gap md:cols-2"
<x-gt-button text="Primary Button" class="primary" />
```
````

Without a Gotime flag, fenced code falls back to standard markdown code
rendering.

## Code Flags (review)

| Flag           | Behaviour                                               |
| -------------- | ------------------------------------------------------- |
| `+code`        | Show the original source only                           |
| `+code-{lang}` | Show source and highlight it as `{lang}`                |
| `+preview`     | Render the block as HTML through Blade                  |
| `+demo`        | Render a Blade preview and show source                  |
| `+demo-folded` | Render a Blade preview with source collapsed by default |
| `+collapse`    | Collapse the source panel for code modes                |
| `+output`      | Show generated HTML output as highlighted code          |

`+output` works by itself, or with `+demo` / `+demo-folded`. It is ignored by
`+preview` alone because preview-only mode has no source or output panel.

## Code Attributes (review)

| Attribute             | Behaviour                                     |
| --------------------- | --------------------------------------------- |
| `class="..."`         | Adds classes to the outer demo wrapper        |
| `preview-class="..."` | Adds classes to the `.code-preview-container` |
| `previewClass="..."`  | Camel-case alias for `preview-class`          |
| `title="..."`         | Changes the collapsible panel label           |

> Note: In demo modes, `class="..."` applies to the outer wrapper. In
> preview-only mode, it applies to the preview container unless
> `preview-class="..."` is set.

## Source Only (review)

Use `+code` when the block should display source without rendering it.

```html +code-blade
<x-gt-button text="Primary Button" class="primary" />
```

For Blade component examples, keep the fence language as `html` so the markdown
renderer handles the block correctly, then use `+code-blade` to highlight the
source as Blade.

## Preview Only (review)

Use `+preview` when the block should render as HTML instead of showing the
source. The content is passed through Laravel Blade, so Blade components and
plain HTML both work.

> Tip: `+preview` is useful for showing Blade component output directly inside
> markdown docs.

```html +preview
<x-gt-button text="Primary Button" class="primary" />
```

## Collapsible Sections (review)

Use collapsible modes when the rendered preview, source, or generated HTML
should be available without making the page harder to scan.

There are two common patterns:

- `+demo-folded` renders the preview and starts the source panel collapsed.
- `+code +collapse` shows source only, but starts that source collapsed.

Use `title="..."` whenever the default `Show Code` label is not specific
enough.

### Preview and Source (review)

Use `+demo` to render a preview and display the source from the same code block.
Best for short examples where seeing both at a glance is useful.

```html +demo
<x-gt-button text="Primary Button" class="primary" />
```

Use `+demo-folded` when the preview should be visible but the source should
start collapsed. This is the default choice for component examples in longer
docs.

```html +demo-folded class="bx" title="View Source"
<x-gt-button text="Primary Button" class="primary" />
```

### Layout Classes (review)

Use `class="..."` to style the outer demo wrapper. Use this for borders,
backgrounds, spacing, or any wrapper-level styling around the preview and source
panel.

Use `preview-class="..."` to style only the rendered preview area. Use this when
the preview needs layout classes, such as a grid, without applying those classes
to the source panel.

```html +demo-folded class="bx" preview-class="grid gap md:cols-2" title="View Source"
<x-gt-button text="Primary Button" class="primary" />
<x-gt-button text="Secondary Button" />
```

### Collapsible Source Only (review)

Use `+code +collapse` when there is no rendered preview and the source should
start hidden. This is useful for longer examples, setup code, or reference
snippets that should stay available without dominating the page.

```html +code +collapse title="View HTML"
<x-gt-button text="Primary Button" class="primary" />
```

### Collapsible Output (review)

Combine `+demo-folded` with `+output` when the page should show the rendered
preview and make both the source and generated HTML available as collapsible
panels. In this mode, `title="..."` changes the generated HTML panel label.
The source panel uses `View Code`.

```html +demo-folded +output class="bx" title="View Output"
<x-gt-button text="Primary Button" class="primary" />
```

> Note: Use `+demo-folded` instead of `+preview +collapse` for preview
> examples. The collapse flag is intended for modes that include a source panel.

## Generated Output (review)

Use `+output` when you want to inspect the HTML produced after the block has
been rendered through Blade. This is particularly useful for debugging Blade
components or showing the difference between the source and the final output.

For example, this source:

```html +code-blade
<x-gt-button text="Primary Button" class="primary" />
```

Produces generated HTML like this:

```html +code
<button type="button" class="btn primary" text="Primary Button">
    Primary Button
</button>
```

Use `+demo +output` when the page should show the rendered preview, the original
source, and the generated HTML. `+demo` is the shorthand for `+preview +code`.

```html +demo +output
<x-gt-button text="Primary Button" class="primary" />
```

Use `+demo-folded +output` for the same three-part output, but with the source
and generated HTML panels collapsed by default.

## Component Blocks (review)

Gotime also registers component blocks using `:::` syntax. The supported
component types and examples are covered in
[markdown-containers](markdown-containers).
