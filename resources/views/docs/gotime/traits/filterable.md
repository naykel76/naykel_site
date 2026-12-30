# Filterable (review)

`Filterable` provides stateful query filtering for Livewire index/list components.

## Filter State (review)

`public array $filters = [];`

Keys are column names. A value is a single value, or an array for multi-value
filters. A date range uses `date_range` and optional `date_range_column`.

## Component Properties (review)

All are optional.

| Property                           | Purpose                                               |
| ---------------------------------- | ----------------------------------------------------- |
| `filterOptions`                    | Per column `mode`, `label` and `displayValues`        |
| `filterableFields`                 | Columns that can be filtered. Empty allows none      |
| `customStartDate`, `customEndDate` | Dates used by the `custom` date range                 |

## Core Methods (review)

| Method                                                               | Behaviour                                                                                                                             |
| -------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- |
| `setFilter(string $key, mixed $value, ?string $column = null): void` | Sets a filter and goes to page 1. An empty value clears it and keeps the page. `0` and `false` aren't empty, but the text `'0'` is    |
| `clearFilter(string $key, mixed $value = null): void`                | Removes the key, or one value from an array. A value does nothing to a single filter. Doesn't reset the page                          |
| `clearAllFilters(): void`                                            | Removes every filter and goes to page 1                                                                                               |
| `isActiveFilter(string $key, mixed $value): bool`                    | Strict match for a single value, loose match within an array                                                                          |
| `getFilterMode(string $key): string`                                 | The configured mode, or `single`. Any other value acts as multi-value                                                                 |

In multi-value mode, setting a selected value again removes it. Passing an array
replaces the selection.

Clearing `date_range` with `clearFilter()` leaves `date_range_column` in place.

## Date Ranges (review)

The values are `all`, `today`, `last7`, `last30`, `thisMonth`, `lastMonth`,
`thisYear`, `lastYear` and `custom`. Any other value throws an error.

The column is `created_at` unless you pass another one. A column stays selected
for later ranges until you pass a different one or call `clearAllFilters()`.

A `custom` range filters nothing until both dates have a value. Changing a date
doesn't reset the page.

## Not Supported (review)

There are no number ranges, "no value" filters or related-record filters.

## Query Integration (review)

| Method                                                                                         | Behaviour                                                               |
| ---------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| `applyFilters($query): Builder`                                                                | Adds `where` or `whereIn` for each filter, skipping columns not allowed |
| `applyDateRangeFilter($query, string $dateRangeValue, string $column = 'created_at'): Builder` | Adds `whereBetween` for a `DateRange` value                             |

Both are protected, so call them from the component. `created_at` date ranges are
allowed even when it isn't listed in `filterableFields`.

## Display Helpers (review)

- `getActiveFilterLabel(string $key): string` returns the configured label, or
  the key.
- `getActiveFilterValue(string $key, mixed $value): string` returns the
  configured display value, or the value as text.

## See Also (review)

- [Filtering: Getting Started](/docs/gotime/guides/filtering-getting-started)
- [Filtering How-Tos](/docs/gotime/guides/filtering-how-tos)
