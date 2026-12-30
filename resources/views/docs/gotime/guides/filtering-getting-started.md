# Filtering: Getting Started

<p class="lead">Add filters to an index page with the Filterable trait, so users can narrow a list to the records they want. </p>

Full API: [Filterable Trait Reference](/docs/gotime/traits/filterable)

## Basic Usage

Add the `Filterable` trait to a Livewire component and pass your query to
`applyFilters()`.

```php +code
use App\Models\Widget;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Naykel\Gotime\Traits\Filterable;

new class extends Component {
    use Filterable, WithPagination;

    #[Locked]
    public array $filterableFields = ['department', 'is_active', 'published_at'];

    #[Computed]
    public function widgets()
    {
        $query = Widget::query();
        $query = $this->applyFilters($query);

        return $query->paginate(16);
    }
};
```

Add the filter buttons to the view.

```html +code-blade
@foreach (\App\Models\Widget::DEPARTMENTS as $key => $name)
    <x-gt-button wire:click="setFilter('department', '{{ $key }}')" text="{{ $name }}" />
@endforeach
```

Show the filtered list.

```html +code-blade
@foreach ($this->widgets as $widget)
    <div wire:key="{{ $widget->id }}">{{ $widget->name }}</div>
@endforeach
```
