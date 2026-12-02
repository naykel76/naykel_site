<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

test('multiple logos keep their SVG IDs and gradient references independent', function () {
    $html = Blade::render('<x-logo class="to-md:hidden" /><x-logo />');

    $document = HTMLDocument::createFromString('<!DOCTYPE html><html><head><title>Logos</title></head><body>' . $html . '</body></html>');
    $ids = [];

    foreach ($document->querySelectorAll('svg') as $logo) {
        $gradient = $logo->querySelector('defs > [id]');

        expect($logo->querySelector('path')->getAttribute('fill'))->toBe('url(#' . $gradient->getAttribute('id') . ')');

        foreach ($logo->querySelectorAll('[id]') as $element) {
            $ids[] = $element->getAttribute('id');
        }
    }

    expect($ids)->toHaveCount(6);
    expect(array_unique($ids))->toHaveCount(6);
});

test('the app layout renders the navbar with desktop and mobile navigation', function () {
    Route::get('/navbar-app-layout-test', fn() => Blade::render('<x-layouts.app>Content</x-layouts.app>'));

    $this->get('/navbar-app-layout-test')->assertOk()
        ->assertSee('class="navbar"', false)
        ->assertSee('Gotime')
        ->assertSee('JTB')
        ->assertSee('Documentation')
        ->assertSee('aria-label="Navigation"', false);
});

test('the package markdown layout uses the shared navbar', function () {
    Route::get('/navbar-markdown-test', fn() => view('gotime::components.layouts.markdown', [
        'data' => ['path' => 'support/alpine/things-that-open-and-close'],
    ]));

    $this->get('/navbar-markdown-test')->assertOk()
        ->assertSee('class="navbar"', false)
        ->assertSee('aria-label="Navigation"', false)
        ->assertSee('Things That Open and Close');
});

test('the package navbar renders with only the available brand components', function (bool $logo, bool $favicon) {
    $disk = Storage::fake('navbar-views');
    $finder = view()->getFinder();
    $originalPaths = $finder->getPaths();

    foreach (['logo' => $logo, 'favicon' => $favicon] as $component => $available) {
        if ($available) {
            $disk->put("components/$component.blade.php", '<svg aria-label="Test ' . $component . '" {{ $attributes }}></svg>');
        }
    }

    $finder->setPaths([$disk->path('')]);
    $finder->flush();

    try {
        $html = view('gotime::components.layouts.partials.navbar')->render();

        expect(str_contains($html, 'aria-label="Test logo"'))->toBe($logo);
        expect(str_contains($html, 'aria-label="Test favicon"'))->toBe($favicon);
        expect($html)->toContain('Gotime', 'aria-label="Navigation"');
    } finally {
        $finder->setPaths($originalPaths);
        $finder->flush();
    }
})->with([
    'logo and favicon' => [true, true],
    'logo only' => [true, false],
    'favicon only' => [false, true],
    'no brand components' => [false, false],
]);
