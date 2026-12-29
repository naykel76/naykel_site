# Livewire Components

<p class="lead">Quick reference for Livewire components.</p>

## Make a Component

```bash +code
php artisan make:livewire directory.component-name
```

```html +code-blade
<livewire:directory.component-name />
```

## Make a Component with a Namespace

```bash +code
php artisan make:livewire namespace::directory.component-name
```

```html +code-blade
<livewire:namespace::directory.component-name />
```

Make sure the namespace is in `config/livewire.php` first.

## Convert a Component

Switch between single-file and multi-file

```bash +code
php artisan livewire:convert directory.component-name
```

To multi-file

```bash +code
php artisan livewire:convert directory.component-name --mfc
```

To single-file

```bash +code
php artisan livewire:convert directory.component-name --sfc
```
