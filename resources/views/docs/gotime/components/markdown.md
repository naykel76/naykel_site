# Markdown (review)

<p class="lead">Render Markdown from a file or inline content using
<code>x-gt-markdown</code>, with an optional table of contents.</p>

## Basic Usage (review)

### From a File (review)

Use the component with a path relative to `resources/views`:

```html +code-blade
<x-gt-markdown path="docs/gotime/components/markdown" />
```

This loads `resources/views/docs/gotime/components/markdown.md`,
renders it through Laravel Markdown, and outputs the processed HTML.

### Inline Markdown (review)

You can also render inline markdown directly in the slot:

```html +code-blade
<x-gt-markdown>
## Inline Markdown

Write markdown directly inside the component.
</x-gt-markdown>
```

## Include Table of Contents (review)

Use `withToc` when you want the component to extract the generated TOC and pass
it to the layout view.

```html +code-blade
<x-gt-markdown path="docs/gotime/installation" withToc />
```

The default component layout renders the markdown content and, when present, a
right sidebar titled `On This Page`.

## Custom Layout (review)

The `layout` property controls which Blade view renders the processed markdown
content.

```html +code-blade
<x-gt-markdown
    path="docs/gotime/installation"
    layout="gotime::components.markdown-bare"
/>
```

Use the default layout when you want Gotime’s standard markdown wrapper. Use a
custom layout when the surrounding page already handles containers or sidebar
structure.

## Path and Source Rules (review)

`path` takes priority over slot content. By default, paths resolve relative to
`resources/views` with `.md` appended automatically.

### Source Priority (review)

`path` takes priority over slot content.

If you pass both, the file content is used and the slot is ignored.

```html +code-blade
<x-gt-markdown path="docs/gotime/installation">
## Ignored Slot Content
</x-gt-markdown>
```

When `path` is set, the component reads from that file. When `path` is empty,
the component renders markdown from the slot.

### Path Resolution (review)

By default, `path` is resolved relative to `resources/views` and the component
appends `.md` automatically.

```html +code-blade
<x-gt-markdown path="docs/gotime/installation" />
```

This resolves to:

```bash +code
resources/views/docs/gotime/installation.md
```

Set `absolute="true"` when you need to point at a file outside the default
`resources/views` resolution.

For example, to render a root `CHANGELOG.md` file:

```html +code-blade
<x-gt-markdown :path="base_path('CHANGELOG')" absolute />
```

## Properties (review)

| Property   | Type     | Default                       | Purpose                                            |
| ---------- | -------- | ----------------------------- | -------------------------------------------------- |
| `path`     | `string` | `''`                          | Markdown file path without the `.md` extension     |
| `absolute` | `bool`   | `false`                       | Treat `path` as an absolute filesystem path        |
| `withToc`  | `bool`   | `false`                       | Extract and render the generated table of contents |
| `layout`   | `string` | `gotime::components.markdown` | View used to render the final content              |
