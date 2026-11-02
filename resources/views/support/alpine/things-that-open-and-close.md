# Things That Open and Close

<p class="lead">Disclosure panels, dropdowns, drawers and modals all open and close
the same way — until the button and the element are no longer a self-contained
pair. This page covers each way of connecting the two, what it costs, and when to
reach for which.</p>

## Where the State Lives

All four answer the same question: how does the button reach the state that
`x-show` reads? They are ordered with the most commonly needed first.

### Simple Toggle

Create a simple toggle using a boolean variable and the `x-show` directive.

The button toggles `open` between true and false; `x-show` reads that state to
show or hide the element.

Both sit inside a single `x-data` that exists only for this toggle. That makes
it self-contained — you can lift the whole thing out and drop it anywhere.

```html +demo
<div x-data="{ open: false }" class="bdr bdr-primary pxy">
    <!-- Button to toggle open state -->
    <button class="btn primary" x-on:click="open = ! open">
        <span x-text="open ? 'Click to Close' : 'Click to Open'"></span>
    </button>

    <!-- Element that opens and closes -->
    <div x-show="open" class="mt">
        Hey there! I am a self-contained toggle.
    </div>
</div>
```

### Container Scope

Here the `x-data` sits on a container that holds other things, not just the
toggle. Everything inside shares that one scope.

Each toggle therefore needs its own property. Two toggles reading `open` would
open and close together.

That is the cost of the shared scope. Copy the simple toggle eighty-five times
and nothing collides, because each copy brings its own `x-data`. Copy a toggle
in here and you have to name its property by hand every time.

```html +demo
<!-- A single x-data, shared by every toggle inside it -->
<div x-data="{ elementOneOpen: false, elementTwoOpen: false }">
    <div class="bdr bdr-primary pxy mb">
        <!-- Button to toggle element one -->
        <button class="btn primary" x-on:click="elementOneOpen = ! elementOneOpen">
            <span x-text="elementOneOpen ? 'Close Element One' : 'Open Element One'"></span>
        </button>

        <!-- Button to toggle element two -->
        <button class="btn secondary" x-on:click="elementTwoOpen = ! elementTwoOpen">
            <span x-text="elementTwoOpen ? 'Close Element Two' : 'Open Element Two'"></span>
        </button>
    </div>

    <!-- Element that opens and closes -->
    <div x-show="elementOneOpen" class="bdr bdr-primary pxy">
        I am element one, controlled by my own property.
    </div>

    <!-- Element controlled by the second property -->
    <div x-show="elementTwoOpen" class="bdr bdr-secondary pxy mt">
        I am element two, controlled by my own property.
    </div>
</div>
```

### Events

When the button and the element are separate components there is no shared
scope at all, so the button cannot reach the element's state.

It dispatches an event instead and the element listens for it, keeping its own
property and toggling itself.

`.window` is needed because the two are not nested — without it the event never
reaches a listener that is not an ancestor of the button.

Anything listening for the same event name on `window` will respond to it, so
unique names are the simple way to keep separate toggles apart.

An event tells another component to do something, but it does not give the button
access to that component's state. That is why it cannot label itself from
`elementOneOpen` the way the earlier examples do.

<!-- how can we toggle the label -->
<!-- relies on component names? -->

```html +demo
<!-- Trigger, a component of its own with no access to the element's state -->
<div class="bdr bdr-primary pxy mb">
    <!-- Bare x-data is required, or Alpine never initialises this button -->
    <button type="button" x-data class="btn primary"
        x-on:click="$dispatch('toggle-element-one')">
        Toggle Element One
    </button>
</div>

<!-- Element that opens and closes, holding its own state -->
<div x-data="{ elementOneOpen: false }"
    x-on:toggle-element-one.window="elementOneOpen = ! elementOneOpen">
    <div x-show="elementOneOpen" class="bdr bdr-primary pxy">
        I am element one, controlled by my own property.
    </div>
</div>
```

### Store

A store holds the state outside any individual component, so anything on the
page can read or write it.

Register it once in `app.js`, then reach it with `$store` from any component.

Both sides read the same value, so the button can label itself again — the one
thing events could not do. There is no wrapper to share and no event wiring
between the two, though the store name itself is global and has to be kept
unique.

```html +demo
<!-- In a real app the store is registered in app.js -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('elementOne', { open: false })
    })
</script>

<!-- Trigger, its own component, reads and writes the store -->
<div class="bdr bdr-primary pxy mb">
    <button type="button" x-data class="btn primary"
        x-on:click="$store.elementOne.open = ! $store.elementOne.open">
        <span x-text="$store.elementOne.open ? 'Close Element One' : 'Open Element One'"></span>
    </button>
</div>

<!-- Element that opens and closes, reads the same store -->
<div x-data x-show="$store.elementOne.open" class="bdr bdr-primary pxy">
    I am element one, controlled by a shared store.
</div>
```

## Teleport

`x-teleport` renders the element somewhere else in the DOM while leaving it in
the `x-data` it was written in, so the toggle keeps working exactly as it did.

Reach for it when an element has to render outside its current DOM ancestry —
commonly fixed positioning, clipping, or stacking problems. One concrete case: an
ancestor with a `transform`, `filter` or `backdrop-filter` becomes the containing
block for a `position: fixed` element, and no positioning value will get it out.

```html +demo
<!-- The toggle is unchanged, only the element moves -->
<div x-data="{ open: false }" class="bdr bdr-primary pxy">
    <!-- Button to toggle open state -->
    <button class="btn primary" x-on:click="open = ! open">
        <span x-text="open ? 'Click to Close' : 'Click to Open'"></span>
    </button>

    <!-- Element that opens and closes, rendered inside #teleport-target -->
    <template x-teleport="#teleport-target">
        <div x-show="open" class="bx primary fixed bottom-1 right-1 z-high">
            I am rendered outside my container.
        </div>
    </template>
</div>

<div id="teleport-target"></div>
```

The content must be wrapped in a `<template>` tag and the target is a CSS
selector. The `fixed` classes here are only so the move is visible.

## Transitions

None of this changes where the state lives. These are three ways to control how
the element appears and disappears once it does.

### x-transition

Add `x-transition` to the element that has `x-show` on it. That is the whole
thing — it fades and scales by default.

```html +demo
<div x-data="{ open: false }" class="bdr bdr-primary pxy">
    <!-- Button to toggle open state -->
    <button class="btn primary" x-on:click="open = ! open">
        <span x-text="open ? 'Click to Close' : 'Click to Open'"></span>
    </button>

    <!-- Element that opens and closes -->
    <div x-show="open" x-transition class="mt">
        I fade and scale in.
    </div>
</div>
```

Modifiers change the default when it is wrong: `.duration.500ms` for timing,
`.opacity` to fade without scaling, `.scale` to control the amount.

### x-collapse

`x-transition` animates opacity and scale, not height. When the element should
push the content below it out of the way, use `x-collapse` instead — it grows
the element from zero to its natural height.

```html +demo
<div x-data="{ open: false }" class="bdr bdr-primary pxy">
    <!-- Button to toggle open state -->
    <button class="btn primary" x-on:click="open = ! open">
        <span x-text="open ? 'Click to Close' : 'Click to Open'"></span>
    </button>

    <!-- Element that opens and closes, x-collapse needs x-show on the same tag -->
    <div x-show="open" x-collapse class="mt">
        I grow to my own height rather than fading in.
    </div>
</div>
```

### CSS Classes

You can also bind classes directly and let CSS handle the animation. This
example slides the panel in from the edge without using `x-show`.

Note that `x-show` is not involved here. The element is never hidden; it is
moved and faded, so it still occupies its space in the layout.

```html +demo
<div x-data="{ open: false }" class="bdr bdr-primary pxy">
    <!-- Button to toggle open state -->
    <button class="btn primary" x-on:click="open = ! open">
        <span x-text="open ? 'Click to Close' : 'Click to Open'"></span>
    </button>

    <!-- Element that opens and closes, moved with classes rather than hidden -->
    <div class="bdr bdr-primary pxy mt transition-all"
        :class="open ? 'translate-x-0 opacity-100' : '-translate-x-full opacity-0'">
        I slide in rather than appear.
    </div>
</div>
```

## Which One to Use

Start at the top and move down only when the option above cannot do the job.
The simple toggle is the only one with no names to keep unique, so use it
whenever the markup allows.

| Option          | Reach for it when                            | Cost                                            |
| --------------- | -------------------------------------------- | ----------------------------------------------- |
| Simple toggle   | The toggle can own its own `x-data`          | None, repeat it as often as you like            |
| Container scope | The state has to live on a shared wrapper    | A unique property for every toggle inside it    |
| Events          | Separate components, and a trigger is enough | Page wide event names, button cannot read state |
| Store           | More than one thing needs to read the value  | Global for the page, and needs registering      |
| Teleport        | The element must render elsewhere in the DOM | Not a state option, stacks with the others      |

The quickest test between events and a store: does the button need to *read* the
state, or only trigger a change? Only trigger a change and an event is fine.
Read it and you want a store.

Teleport can also save you a step. Writing the panel beside its button and
teleporting it to where it belongs keeps it a simple toggle, in a situation that
would otherwise push you to a store.


