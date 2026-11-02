# Drawer

<p class="lead">Open a temporary panel with space for navigation or other content.</p>

## Basic Usage

Put your button in the `toggle` slot and the panel content inside the drawer.
The button and panel share `open`. Set it to `true` to open the drawer or
`false` to close it.

```html +demo-folded
<x-gt-drawer label="Example drawer">
    <x-slot:toggle>
        <button type="button" class="btn" x-on:click="open = !open" :aria-expanded="open">
            Open drawer
        </button>
    </x-slot:toggle>

    <p>Drawer content goes here.</p>
</x-gt-drawer>
```

The drawer opens from the left. Close it with its Close button, the backdrop
or Escape. Its content scrolls between the header and optional footer.

## Customising

### Header and Footer

The `header` slot replaces the heading beside the Close button. The optional
`footer` slot adds content below the scrolling body. Add these slots inside
`<x-gt-drawer>`.

```html +code-blade
<x-slot:header>My site</x-slot:header>

<x-slot:footer>Contact: hello@example.com</x-slot:footer>
```

### Mobile Navbar

Place the drawer inside your navbar. Hide its toggle at the same breakpoint
that shows the desktop menu.

```html +code-blade
<nav class="navbar">
    <x-gt-nav layout="dropdown" excludeWrapper class="to-md:hidden" />

    <x-gt-drawer label="Navigation">
        <x-slot:toggle>
            <button type="button" class="btn md:hidden" x-on:click="open = !open"
                :aria-expanded="open" aria-haspopup="dialog"
                x-on:resize.window="if (!$el.getClientRects().length) open = false">
                Menu
            </button>
        </x-slot:toggle>

        <x-gt-nav />
    </x-gt-drawer>
</nav>
```

The resize handler closes the drawer when its button becomes hidden. The drawer
itself does not prescribe a breakpoint.

## Properties

| Property | Type     | Default  | Purpose               |
| -------- | -------- | -------- | --------------------- |
| `label`  | `string` | `Drawer` | Accessible panel name |

Other attributes apply to the panel.

## Slots

| Slot      | Purpose                                           |
| --------- | ------------------------------------------------- |
| Default   | Scrolling drawer content                          |
| `toggle`  | Your button, with access to `open`                 |
| `header`  | Optional heading content beside the Close button  |
| `footer`  | Optional content below the scrolling body          |

## How It Works

The toggle and panel share one Alpine scope. There are no names or events to
connect. Alpine's `x-teleport` places the panel under the page's `body` while
keeping that shared scope. This prevents navbar styles from changing the panel's
layout.

Closed panels are inert. Alpine's Focus plugin handles focus entry, Tab trapping,
focus return and scroll locking. Livewire already includes the plugin.

See [Things That Open and Close](/support/alpine/things-that-open-and-close)
for more about Alpine scopes and teleporting content.

## Building a Custom Layout

Use `x-gt-drawer.base` for your own presentation. It provides the shared `open`
state, toggle slot, backdrop, panel and focus handling. Supply your panel classes
and content, including a close button with `x-on:click="open = false"`.
The default `x-gt-drawer` adds the standard header, scrolling body and footer.
