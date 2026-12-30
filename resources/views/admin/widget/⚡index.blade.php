<?php

use App\Models\Widget;
use Naykel\Gotime\Livewire\BaseIndex;
use Naykel\Gotime\Traits\Searchable;
use Naykel\Gotime\Traits\Sortable;

new class extends BaseIndex
{
    use Searchable, Sortable;

    protected string $modelClass = Widget::class;

    protected function configKey(): string
    {
        return 'widget';
    }

    protected function query($query)
    {
        $query = $this->applySorting($query);
        $query = $this->applySearch($query);

        return $query;
    }
};
?>

<div>
    <h1>{{ $title }}</h1>

    <x-gt-search-input />

    {{-- Each click replaces the previous status filter --}}
    @foreach (\App\Models\Widget::STATUS as $key => $name)
        <x-gt-button wire:click="setFilter('status', '{{ $key }}')" text="{{ $name }}"
            @class([
                'sm',
                'dark' => $this->isActiveFilter('status', $key),
                'light' => !$this->isActiveFilter('status', $key),
            ]) />
    @endforeach

    <x-gt-button wire:click="clearAllFilters" text="Clear" class="sm primary" />

    <x-gt-table>
        <x-slot:thead>
            <tr>
                <x-gt-table.th wire:click="sortBy('code')" sortable :direction="$this->getSortDirection('code')"> Code </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('name')" sortable :direction="$this->getSortDirection('name')"> Name </x-gt-table.th>
                <x-gt-table.th> Department </x-gt-table.th>
                <x-gt-table.th> Status </x-gt-table.th>
                <x-gt-table.th> Active </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('price')" sortable :direction="$this->getSortDirection('price')"> Price </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('published_at')" sortable :direction="$this->getSortDirection('published_at')"> Published </x-gt-table.th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @forelse($this->items as $item)
                <tr wire:key="{{ $item->id }}">
                    <td class="whitespace-nowrap">{{ $item->code }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ \App\Models\Widget::DEPARTMENTS[$item->department] ?? '' }}</td>
                    <td>{{ \App\Models\Widget::STATUS[$item->status] ?? '' }}</td>
                    <td>{{ $item->is_active ? 'Yes' : 'No' }}</td>
                    <td class="tar">{{ $item->price === null ? '' : number_format((float) $item->price, 2) }}</td>
                    <td class="whitespace-nowrap">{{ $item->publishedAt() }}</td>
                </tr>
            @empty
                <tr>
                    <td class="tac pxy" colspan="7">No records found...</td>
                </tr>
            @endforelse
        </x-slot:tbody>
    </x-gt-table>

    {{ $this->items->links('gotime::pagination.livewire') }}
</div>
