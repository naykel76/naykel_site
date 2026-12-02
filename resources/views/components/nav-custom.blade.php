<x-gotime::nav.base :class="$navClass">
    <ul {{ $attributes->merge(['class' => 'menu']) }}>
        @foreach ($menuItems as $item)
            @if ($item->hasChildren)
                <li x-data="{ open: @js($open) }">
                    <x-gotime::nav.partials.parent-button :label="$item->name" :active="false" />
                    <ul x-show="open" x-collapse>
                        @include('gotime::components.nav.partials.children', ['children' => $item->children])
                    </ul>
                </li>
            @else
                <li>
                    <a href="{{ $item->url }}">{{ $item->name }}</a>
                </li>
            @endif
        @endforeach
    </ul>
</x-gotime::nav.base>
