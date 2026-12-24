<?php

use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Naykel\Gotime\GotimeServiceProvider;

test('publishes only the navbar partial to the application and preserves existing edits', function (): void {
    $disk = Storage::fake('navbar-publishing');
    $publishes = ServiceProvider::$publishes;
    $groups = ServiceProvider::$publishGroups;
    $paths = ServiceProvider::pathsToPublish(null, 'gotime-navbar');

    expect($paths)->toHaveCount(1);

    try {
        foreach ($paths as $source => $destination) {
            expect(realpath($source))->toBe(realpath(base_path('vendor/naykel/gotime/resources/views/components/layouts/partials/navbar.blade.php')));
            expect($destination)->toBe(resource_path('views/components/layouts/partials/navbar.blade.php'));

            $isolatedDestination = $disk->path('components/layouts/partials/navbar.blade.php');
            ServiceProvider::$publishes[GotimeServiceProvider::class][$source] = $isolatedDestination;
            ServiceProvider::$publishGroups['gotime-navbar'][$source] = $isolatedDestination;
        }

        $this->artisan('gotime:navbar', ['--no-interaction' => true])
            ->assertSuccessful();

        expect($disk->allFiles())->toBe(['components/layouts/partials/navbar.blade.php']);
        expect($disk->get('components/layouts/partials/navbar.blade.php'))->toBe(file_get_contents($source));

        $disk->put('components/layouts/partials/navbar.blade.php', '<nav>My customised navbar</nav>');

        $this->artisan('gotime:navbar', ['--no-interaction' => true])
            ->assertSuccessful();

        expect($disk->get('components/layouts/partials/navbar.blade.php'))->toBe('<nav>My customised navbar</nav>');
    } finally {
        ServiceProvider::$publishes = $publishes;
        ServiceProvider::$publishGroups = $groups;
    }
});

test('shows the navbar publish shortcut and its description in Artisan help', function (): void {
    $this->artisan('gotime:navbar', ['--help' => true])
        ->expectsOutputToContain('Publish Gotime navbar partial')
        ->assertSuccessful();
});

test('returns the publisher exit code when publishing fails', function (): void {
    Artisan::registerCommand(new ClosureCommand('vendor:publish {--tag=}', function (): int {
        return 17;
    }));

    $this->artisan('gotime:navbar', ['--no-interaction' => true])
        ->assertExitCode(17);
});
