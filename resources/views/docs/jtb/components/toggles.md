# Toggles

<p class="lead">Controls that switch something between two states, like a burger that opens a drawer.</p>

## Burger

### Basic Usage

- `btn icon-only` makes a square button around the icon
- `wh-1.5` sizes the icon. Without it the icon matches the text size

```html +demo-folded class="bx example-jtb"
<button class="btn icon-only">
    <svg class="wh-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>
</button>
```

### Utility Example

- `wh-2 flex items-center justify-center` makes a square button and centres
  the icon
- `wh-1.5` sizes the icon

```html +demo-folded class="bx example-utils"
<button class="wh-2 flex items-center justify-center">
    <svg class="wh-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>
</button>
```

## Chevron

### Basic Usage

- `chevron` animates the icon's rotation
- Adding `open` rotates it 180°. Click the demo to see it

```html +demo-folded class="bx example-jtb"
<button x-data="{ open: false }" x-on:click="open = !open" class="btn icon-only">
    <svg :class="{ open }" class="chevron wh-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path d="m19.5 8.25-7.5 7.5-7.5-7.5" />
    </svg>
</button>
```

### Utility Example

- `rotate-180` turns the icon upside down
- `transition-all` animates the rotation. `transition-transform` doesn't,
  because `rotate-180` sets `rotate`, not `transform`

```html +demo-folded class="bx example-utils"
<button x-data="{ open: false }" x-on:click="open = !open" class="wh-2 flex items-center justify-center">
    <svg :class="open && 'rotate-180'" class="wh-1.5 transition-all" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path d="m19.5 8.25-7.5 7.5-7.5-7.5" />
    </svg>
</button>
```
