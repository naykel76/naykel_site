<nav class="navbar">
    <div class="flex-centered gap-05">
        <a href="{{ url('/') }}" class="flex">
            @if (view()->exists('components.logo'))
                <x-dynamic-component component="logo" class="to-md:hidden" />
            @endif
            @if (view()->exists('components.favicon'))
                <x-dynamic-component component="favicon" class="md:hidden" />
            @endif
        </a>
    </div>

    <x-gt-nav layout="dropdown" excludeWrapper class="to-md:hidden" />

    <x-gt-drawer label="Navigation">
        <x-slot:header>
            <x-logo />
        </x-slot:header>

        <x-slot:toggle>
            {{-- not hidden for convenience but should be md:hidden in production --}}
            <button type="button" class="btn icon-only" x-on:click="open = !open">
                <x-gt-icon name="bars-3" class="wh-1.5" />
            </button>
        </x-slot:toggle>

        <x-gt-nav />
    </x-gt-drawer>
</nav>
