# Routing and Redirects

<p class="lead">Quick reference for routes and redirects.</p>

## Routes

```php +code
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
```

## Redirect Routes

A route that only sends one URL to another

```php +code
Route::redirect('/here', '/there');
```

It returns a `302` by default. For a permanent `301`

```php +code
Route::permanentRedirect('/here', '/there');
```
