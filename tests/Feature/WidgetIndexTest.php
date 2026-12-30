<?php

use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders the index page with the configured values', function () {
    Widget::factory()->create([
        'name' => 'Sprocket',
        'department' => 'GAD',
        'price' => '49.90',
        'published_at' => '2026-03-15 10:00:00',
    ]);

    $this->assertDatabaseHas('widgets', ['price' => 4990]);

    config(['gotime.date_format' => 'd-m-Y']);

    $this->get(route('admin.widgets.index'))
        ->assertOk()
        ->assertSeeInOrder(['Sprocket', 'Gadgets', '49.90', '15-03-2026']);
});

it('sorts by name and reverses on a second click', function () {
    Widget::factory()->create(['name' => 'Bravo']);
    Widget::factory()->create(['name' => 'Alpha']);

    Livewire::test('admin::widget.index')
        ->assertSeeInOrder(['Alpha', 'Bravo'])
        ->call('sortBy', 'name')
        ->assertSeeInOrder(['Bravo', 'Alpha']);
});

it('searches by code and name only', function (string $search) {
    Widget::factory()->create(['code' => 'AAA-111', 'name' => 'Sprocket', 'slug' => 'first']);
    Widget::factory()->create(['code' => 'BBB-222', 'name' => 'Flange', 'slug' => 'hidden']);

    Livewire::test('admin::widget.index')
        ->set('search', $search)
        ->assertSee('Sprocket')
        ->assertDontSee('Flange');
})->with(['AAA-111', 'Sprock']);

it('paginates sixteen widgets per page', function () {
    Widget::factory(17)->create();

    $component = Livewire::test('admin::widget.index');

    expect($component->instance()->items)->toHaveCount(16);
});

it('filters by status within the search results and clears', function () {
    Widget::factory()->create(['name' => 'Sprocket one', 'status' => 'active']);
    Widget::factory()->create(['name' => 'Sprocket two', 'status' => 'archived']);
    Widget::factory()->create(['name' => 'Flange', 'status' => 'active']);

    Livewire::test('admin::widget.index')
        ->call('setFilter', 'status', 'active')
        ->assertSee(['Sprocket one', 'Flange'])
        ->assertDontSee('Sprocket two')
        ->set('search', 'Sprocket')
        ->assertSee('Sprocket one')
        ->assertDontSee(['Sprocket two', 'Flange'])
        ->call('clearAllFilters')
        ->assertSee(['Sprocket one', 'Sprocket two']);
});
