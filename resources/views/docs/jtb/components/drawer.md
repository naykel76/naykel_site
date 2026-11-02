# Drawer

<p class="lead">A panel that slides over the page from the edge, with an overlay behind it. A drawer covers the content. For a column that sits beside the content, use a <a href="/docs/jtb/layouts/sidebar-main">sidebar</a>.</p>

## Basic Usage

The drawer is fixed to the window and hidden off-screen until opened. A button
anywhere on the page opens it. The overlay, Escape and the close button close
it.

- `fixed top-0 bottom-0 left-0` pins the drawer to the window edge
- `z-highest` keeps the drawer above the `overlay`
- `drawerOpen` switches the drawer between `-translate-x-full` and
  `translate-x-0`, and `transition-all` animates the slide
- `flex-1 overflow-y-auto` on the `nav` scrolls the menu between a fixed header
  and footer
- The open button sends `open-drawer` with the drawer's name. The drawer
  listens for it, so the button can sit outside the drawer

```html +demo-folded class="example-utils"
<div x-data="{ drawerOpen: false }" x-on:keydown.escape.window="drawerOpen = false" x-on:open-drawer.window="drawerOpen = $event.detail.name === 'nav'">
    <div x-show="drawerOpen" x-on:click="drawerOpen = false" class="overlay"></div>

    <aside :class="drawerOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed top-0 bottom-0 left-0 z-highest w-16 flex-col bg-white bdr-r transition-all">
        <header class="flex items-center justify-between pxy-075 bdr-b">
            <div class="h-2 w-8 bg-slate-200 rounded"></div>
            <button x-on:click="drawerOpen = false" class="btn sm">Close</button>
        </header>

        <nav class="flex-1 overflow-y-auto pxy-075 space-y">
            <div class="h-6 bg-slate-200 rounded"></div>
            <div class="h-12 bg-slate-200 rounded"></div>
            <div class="h-6 bg-slate-200 rounded"></div>
        </nav>

        <footer class="pxy-075 bdr-t">
            <div class="h-2 bg-slate-200 rounded"></div>
        </footer>
    </aside>
</div>

<div x-data>
    <button x-on:click="$dispatch('open-drawer', { name: 'nav' })" class="btn primary">Open drawer</button>
</div>
```

### How It Works

- Alpine state only exists inside the element that declares it with `x-data`.
  A button outside that element can't read or set `drawerOpen`
- The event crosses that boundary. The drawer still owns its state, and the
  button only asks it to open
- Every drawer listens for the same `open-drawer` event and opens only when the
  name matches its own. Opening one drawer closes any other that's open
- The name is sent as `{ name: 'nav' }`, the same shape Livewire sends with
  `$this->dispatch('open-drawer', name: 'nav')`
- A button inside the drawer's `x-data` can still set `drawerOpen` directly,
  like the close button
- The button needs an `x-data` of its own, because Alpine only runs `x-on`
  inside one
