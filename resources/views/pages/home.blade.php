<x-layouts.app :title="$title ?? null">

    <table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Acoustic Guitar</td>
            <td>Instruments</td>
            <td>$799</td>
        </tr>
        <tr>
            <td>Studio Headphones</td>
            <td>Audio Gear</td>
            <td>$249</td>
        </tr>
        <tr>
            <td>MIDI Keyboard</td>
            <td>Controllers</td>
            <td>$189</td>
        </tr>
    </tbody>
</table>

    <h1>{{ $title }}</h1>
        <svg class="wh-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
     <div class="flex items-center pxy-05 bdr-b bg-white md:hiden">
            <button x-on:click="drawerOpen = true" class="wh-2 flex items-center justify-center">
                <svg class="wh-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

    <h2>Navigation documentation</h2>
    <ul>
        <li><a href="{{ route('docs.gotime.components.nav') }}">Nav component</a></li>
        <li><a href="{{ route('docs.gotime.core-concepts.nav-json-configuration') }}">Nav JSON configuration</a></li>
        <li><a href="{{ route('docs.gotime.guides.nav-design-guide') }}">Nav design guide</a></li>
    </ul>


    <x-gt-nav filename="nav-main" layout="simple" />
</x-layouts.app>
