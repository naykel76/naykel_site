<?php

use Illuminate\Support\Facades\Route;
use Naykel\Gotime\RouteBuilder;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/', function () {
    return view('pages.home', ['title' => 'Welcome']);
})->name('home');

(new RouteBuilder('nav-main'))->create();
(new RouteBuilder('nav-naykel', 'components.layouts.docs'))->create();
(new RouteBuilder('nav-gotime', 'components.layouts.docs'))->create();
(new RouteBuilder('nav-jtb', 'components.layouts.docs'))->create();
(new RouteBuilder('nav-laravel', 'components.layouts.docs'))->create();
(new RouteBuilder('nav-livewire', 'components.layouts.docs'))->create();
(new RouteBuilder('nav-support', 'components.layouts.docs'))->create();

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
*/

// (new RouteBuilder('nav-admin'))->create();

Route::prefix('admin/widgets')->name('admin.widgets')->group(function () {
    Route::livewire('/', 'admin::widget.index')->name('.index');
});
