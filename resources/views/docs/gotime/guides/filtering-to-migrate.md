# Filtering Guide: To Migrate (review)

## Creating Filters (review)

### Single-Value Filter (review)

Only one value can be active for the column at a time. This is the default.

```html +code-blade
<x-gt-button wire:click="setFilter('is_active', 1)" text="Active" />
<x-gt-button wire:click="setFilter('is_active', 0)" text="Inactive" />
```

This adds `WHERE is_active = 1` (or `0`) to the query.

Send zero as a number. The text `'0'`, for example from a `<select>`, clears the
filter instead of applying it.

### Multi-Select Filter (review)

Set the column's `mode` to `multi` in `$filterOptions`. Each call adds the value,
and calling it again with the same value removes it.

```php +code
public array $filterOptions = [
    'department' => ['mode' => 'multi'],
];
```

```html +code-blade
@foreach (\App\Models\Widget::DEPARTMENTS as $key => $name)
    <x-gt-button wire:click="setFilter('department', '{{ $key }}')" text="{{ $name }}"
        @class([
            'xs violet' => $this->isActiveFilter('department', $key),
            'xs violet-outline' => !$this->isActiveFilter('department', $key),
        ]) />
@endforeach
```

With two departments selected the query is
`WHERE department IN ('GAD', 'WID')`.

### Date Range Filter (review)

Use the `date_range` key with a `DateRange` value. The column is `created_at`
unless you pass another one, which must be in `filterableFields`.

```html +code-blade
<x-gt-button wire:click="setFilter('date_range', 'thisMonth')" text="Created this month" />
<x-gt-button wire:click="setFilter('date_range', 'thisMonth', 'published_at')" text="Published this month" />
```

The values are `all`, `today`, `last7`, `last30`, `thisMonth`, `lastMonth`,
`thisYear`, `lastYear` and `custom`. Any other value throws an error.

For `custom`, add both date properties to the component. Nothing is filtered
until both have a value.

```php +code
public ?string $customStartDate = null;
public ?string $customEndDate = null;
```

```html +code-blade
<x-gt-button wire:click="setFilter('date_range', 'custom')" text="Custom" />
<input type="date" wire:model.live="customStartDate" />
<input type="date" wire:model.live="customEndDate" />
```

Changing either date doesn't go back to the first page.

A date column stays selected after the range is cleared with
`clearFilter('date_range')`, and the next range without a column uses it. Use
`clearAllFilters` to reset it, or always pass the column.

## Clearing Filters (review)

```html +code-blade
{{-- Everything --}}
<x-gt-button wire:click="clearAllFilters" text="Clear All Filters" />

{{-- One column --}}
<x-gt-button wire:click="clearFilter('is_active')" text="Clear Status" />

{{-- One value of a multi-select column --}}
<x-gt-button wire:click="clearFilter('department', 'GAD')" text="Remove Gadgets" />
```

`clearFilter()` doesn't go back to the first page. `clearAllFilters()` does.

## Checking if a Filter is Active (review)

```html +code-blade
@if ($this->isActiveFilter('is_active', 1))
    <!-- Filter is active -->
@endif
```

Use it to highlight the active button.

```html +code-blade
{{-- Each click replaces the previous status filter --}}
@foreach (\App\Models\Widget::STATUS as $key => $name)
    <x-gt-button wire:click="setFilter('status', '{{ $key }}')" text="{{ $name }}"
        @class([
            'dark' => $this->isActiveFilter('status', $key),
            'light' => !$this->isActiveFilter('status', $key),
        ]) />
@endforeach
```

For a single-value filter the type must match, so `1` and `'1'` are different.
Multi-select values are compared loosely.

## Displaying Active Filters (review)

Show which filters are on and let users remove them. `date_range_column` is
stored in `$filters` but isn't a filter, so skip it.

```html +code-blade
@if (collect($filters)->except('date_range_column')->isNotEmpty())
    @foreach ($filters as $column => $values)
        @continue($column === 'date_range_column')

        @if (is_array($values))
            @foreach ($values as $value)
                <x-gt-button wire:click="clearFilter('{{ $column }}', '{{ $value }}')"
                    text="{{ $this->getActiveFilterLabel($column) }}: {{ $this->getActiveFilterValue($column, $value) }} ×" />
            @endforeach
        @else
            <x-gt-button wire:click="clearFilter('{{ $column }}')"
                text="{{ $this->getActiveFilterLabel($column) }}: {{ $this->getActiveFilterValue($column, $values) }} ×" />
        @endif
    @endforeach

    <x-gt-button wire:click="clearAllFilters" text="Clear All" />
@endif
```

Labels and values come from `$filterOptions`.

```php +code
public array $filterOptions = [
    'department' => [
        'mode' => 'multi',
        'label' => 'Department',
        'displayValues' => Widget::DEPARTMENTS,
    ],
    'is_active' => [
        'label' => 'Status',
        'displayValues' => [1 => 'Active', 0 => 'Inactive'],
    ],
];
```

Without an entry you see the raw text, such as `is_active: 1`. With the options
above you see `Status: Active`. Add a `date_range` entry to name the date
ranges.

## Using Filters with Search (review)

GoTime's `applySearch()` doesn't group its conditions, so a record can match the
search and show even though a filter should hide it. Until that's fixed, wrap
the search in a group. This assumes the component also uses `Searchable`.

```php +code
public array $searchableFields = ['code', 'name'];

#[Computed]
public function widgets()
{
    $query = Widget::query();
    $query->where(fn ($group) => $this->applySearch($group));

    $query = $this->applyFilters($query);

    return $query->paginate(16);
}
```

## Not Supported (review)

`applyFilters()` only matches a column against a value, a list of values or a
date range. It has no number ranges, "no value" filters or related-record
filters.

## Frequently Asked Questions (review)

### Why isn't my filter working? (review)

Check the column is listed in `$filterableFields`. Columns that aren't listed are
ignored.
