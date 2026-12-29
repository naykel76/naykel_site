<x-layouts.app :title="$title ?? null">

    <section class="bg-blue-950 py-5-3-2 txt-white">
        <div class="container">
            <div class="container-md tac">
                <h1 class="txt-3 txt-blue-500">Show, don't tell.</h1>
                <p class="lead">A living reference for building with Laravel, Livewire and Gotime.</p>
                <p class="lead fw6 mt-0">Real examples, no waffle, ready to copy, tweak and ship.</p>
            </div>
        </div>
    </section>


    <div class="container py-3">
        <livewire:admin::widget.index />
    </div>

</x-layouts.app>
