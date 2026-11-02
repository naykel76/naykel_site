<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

test('renders a drawer with its toggle and custom content', function () {
    Route::get('/drawer-test', fn() => Blade::render(<<<'BLADE'
        <x-gt-drawer label="Site navigation">
            <x-slot:toggle><button type="button" x-on:click="open = !open">Open navigation</button></x-slot:toggle>
            <x-slot:header>Site brand</x-slot:header>
            <a href="/about">About us</a>
            <x-slot:footer>Drawer footer</x-slot:footer>
        </x-gt-drawer>
        BLADE));

    $response = $this->get('/drawer-test')->assertOk()
        ->assertSeeInOrder(['Open navigation', 'Site brand', 'Close', 'About us', 'Drawer footer'])
        ->assertSee('role="dialog"', false)
        ->assertSee('aria-label="Site navigation"', false);

    $document = HTMLDocument::createFromString('<!DOCTYPE html><html><head><title>Drawer</title></head><body>' . $response->getContent() . '</body></html>');

    expect($document->getElementsByTagName('button')->item(0)->getAttribute('type'))->toBe('button');
});

test('renders a drawer without optional header or footer slots', function () {
    $html = Blade::render('<x-gt-drawer label="Details"><p>Details content</p></x-gt-drawer>');

    expect($html)->toContain('Details', 'Details content', '>Close</button>')->not->toContain('<footer');
});

test('supports a bare drawer base without the default presentation', function () {
    $html = Blade::render('<x-gt-drawer.base label="Custom panel" class="fixed"><p>Custom content</p></x-gt-drawer.base>');

    expect($html)->toContain('aria-label="Custom panel"', 'Custom content')
        ->not->toContain('<header', '<footer', 'w-16');
});

test('allows multiple drawers without requiring target names', function () {
    $html = Blade::render(<<<'BLADE'
        <x-gt-drawer label="Navigation">
            <x-slot:toggle><button type="button">Open navigation</button></x-slot:toggle>
            Navigation content
        </x-gt-drawer>
        <x-gt-drawer label="Help">
            <x-slot:toggle><button type="button">Open help</button></x-slot:toggle>
            Help content
        </x-gt-drawer>
        BLADE);

    expect($html)->toContain('Open navigation', 'aria-label="Navigation"', 'Navigation content', 'Open help', 'aria-label="Help"', 'Help content');
});
