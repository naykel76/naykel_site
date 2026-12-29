# Livewire Quick Reference (review)

<p class="lead">Quick reference for Livewire.</p>

## Artisan Commands (review)

For a complete reference, see the [official documentation](https://livewire.laravel.com/docs/4.x/components).

See [Livewire Components](/support/livewire/components) for creating and converting them.

### Stubs and Layouts (review)

Publishes customizable stub files for generating components

```bash +code
php artisan livewire:stubs
```

Generates a default layout file at `resources/views/layouts/app.blade.php`, or
wherever `component_layout` in the config points

```bash +code
php artisan livewire:layout
```

## Publishing Assets (review)

### Config (review)

```bash +code
php artisan livewire:publish --config
```

### Pagination Views (review)

```bash +code
php artisan livewire:publish --pagination
```

## Passing Data to Layouts (review)

Use the `#[Layout]` attribute to specify a layout for a component and pass data
to it.

```php +code
new #[Layout('layouts::app', ['title' => 'The Page Title'])] class extends Component {
    // ...
};
```

The attribute cannot take dynamic data. For that, set the layout in the
`render()` method.

```php +code
public function render()
{
    return $this->view()
        ->layout('layouts::app', ['title' => $this->title]);
}
```

## HTML Directives (review)

```html +code-blade
<!-- display element when sending a request -->
<div wire:loading> Saving post... </div>
<!-- remove element when sending a request -->
<div wire:loading.remove>...</div>
<!-- toggle class during request -->
<button wire:loading.class="txt-muted">Save</button>
```

Target specific elements with `wire:target` and `wire:loading.class` or
`wire:loading.attr`

```html +code-blade
<button wire:click="save" wire:loading.attr="disabled" wire:target="save">Save</button>
```

## Security (review)

See the [security documentation](https://livewire.laravel.com/docs/4.x/security).
Treat every public property as user input.

### Model Properties (review)

Store the whole model rather than its id. Livewire prevents the id from being
changed in the browser.

```php +code
class ShowPost extends Component
{
    public Post $post;

    // ...
}
```

### Locked Properties (review)

A `#[Locked]` property throws an error if the browser tries to change it.

```php +code
use Livewire\Attributes\Locked;

class ShowPost extends Component
{
    #[Locked]
    public $postId;

    // ...
}
```

### Authorising Actions (review)

Check permission inside the action, because an unlocked id can be changed in
the browser.

```php +code
class ShowPost extends Component
{
    public $postId;

    public function delete()
    {
        $post = Post::findOrFail($this->postId);

        $this->authorize('delete', $post);

        $post->delete();
    }
}
```

## Real-time Validation (review)

Rules declared with `#[Validate]` run whenever the property is updated on the
server. Add `.live` or `.live.blur` to `wire:model` to send that update before
the form is submitted.

```php +code
#[Validate('required|email')]
public string $email = '';
```

```html +code-blade
<input type="email" wire:model.live.blur="email">
```

- With `wire:model.live.blur`, validation runs when the user leaves the field.
- With `wire:model.live`, it runs as they type.
- `wire:model.blur` without `.live` does not send a request.

## Dates as Booleans (review)

### Model Accessor (review)

Add an accessor and mutator that casts the date column to a boolean.

```php +code
protected function publishedAt(): Attribute
{
    return Attribute::make(
        get: fn ($value) => $value ? true : false,
        set: fn ($value) => $value ? now() : null,
    );
}
```

Setting `true` again replaces the stored date with the current time.

To display the actual date, use `getRawOriginal()`. `getOriginal()` runs the
accessor, so it returns the boolean.

```php +code
public function getOriginalPublishedAt()
{
    return $this->getRawOriginal('published_at');
}
```

### Form Object (review)

Define the property as a boolean.

```php +code
#[Validate('boolean')]
public ?bool $published_at = null;
```

`setFormProperties()` reads the value through the accessor.

```php +code
public function init(Widget $model): void
{
    $this->editing = $model;
    $this->setFormProperties($this->editing);
}
```

### Binding (review)

```html +code-blade
<x-gt-toggle wire:model="form.published_at" label="Published" />
```

The boolean is converted back to a date, or `null`, when saved.
