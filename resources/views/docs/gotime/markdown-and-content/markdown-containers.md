# Markdown Containers (review)

<p class="lead">Wrap Markdown content in collapses, boxes and show-more sections
using Gotime's component blocks.</p>

## Container Syntax (review)

Use an opening `:::` line with the component type and attributes, then close the
block with another `:::` line.

If no type is provided, the block falls back to `box`.

````markdown +code
::: collapse title="Click to expand" opened
Hidden markdown content.
:::
````

Component blocks can contain normal markdown, lists, headings, and Gotime code
fences.

## Container Types (review)

| Type              | Behaviour                                      |
| ----------------- | ---------------------------------------------- |
| `collapse`        | Card-style collapsible section                 |
| `collapse-button` | Minimal collapsible section with a button      |
| `box`             | Always-visible boxed content                   |
| `show-more`       | Minimal show-more/show-less toggle             |

Unknown component types fall back to the `collapse` style.

## Attributes (review)

| Attribute     | Works With                                  | Behaviour                       |
| ------------- | ------------------------------------------- | ------------------------------- |
| `title="..."` | `collapse`, `collapse-button`, `box`        | Sets the heading or button text |
| `opened`      | `collapse`, `collapse-button`, `show-more`  | Starts expanded                 |
| `class="..."` | All container types                         | Adds classes to the wrapper     |

Attributes can be quoted, unquoted, or boolean flags. Attribute order does not
matter.

## Card Collapse (review)

Use `collapse` for FAQ-style content or sections that need a visible card.

::: collapse title="What is a card collapse?"
This is a card-style collapsible section with:

- A white background
- Border and shadow classes
- A rotating chevron icon
- A full-width toggle button
:::

::: collapse title="Starts open" opened
Add the `opened` flag to render the collapse expanded by default.
:::

::: collapse title="Custom classes" class="mt-2"
Use `class="..."` to add wrapper classes.
:::

## Button Collapse (review)

Use `collapse-button` for a lightweight toggle without card styling.

::: collapse-button title="Show source"

```html +code
<x-gt-button text="Click me" class="primary" />
```

:::

::: collapse-button title="Already open" opened
This section starts expanded because it has the `opened` flag.
:::

## Box (review)

Use `box` for always-visible notes, warnings, tips, or callouts.

::: box title="Important note" class="danger"
This box has a title and a custom class.
:::

::: box class="bg-gray-100"
This box has no title.
:::

## Show More (review)

Use `show-more` when the button text should switch between `Show More` and
`Show Less`.

::: show-more
This content starts hidden and is toggled by the generated show-more button.
:::

::: show-more opened class="mt-2"
This show-more block starts open and has a custom wrapper class.
:::

## Nested Code Blocks (review)

Gotime code fences keep their rendering behaviour inside component blocks.

::: collapse title="Component example with preview"
Here is a button component:

```html +demo-folded
<x-gt-button text="Primary Button" class="primary" />
```

The nested code block still renders its preview and collapsible source.
:::

## Implementation (review)

The extension is registered by
`Naykel\Gotime\Extensions\Markdown\Component\ComponentExtension`.

Built-in styles are registered in `ComponentExtension` through
`Naykel\Gotime\Extensions\Markdown\Component\Rendering\StyleRegistry`:

- `collapse` uses `Styles\Card`
- `collapse-button` uses `Styles\Button`
- `box` uses `Styles\Box`
- `show-more` uses `Styles\ShowMore`

To add another component type, create a style class that implements
`Naykel\Gotime\Extensions\Markdown\Component\Styles\StyleInterface`, then
register it with `StyleRegistry::register()`.
