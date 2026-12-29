<div class="bx mt">
    <div class="bx-header flex va-c gap-05">
        <div class="bx-title">Active Filters:</div>
        @forelse ($filters as $key => $value)
            @if (is_array($value))
                @foreach ($value as $singleValue)
                    <x-gt-button wire:click="clearFilter('{{ $key }}', '{{ $singleValue }}')" class="dark xs"
                        text="{{ $this->getActiveFilterLabel($key) }}: {{ $this->getActiveFilterValue($key, $singleValue) }}"
                        icon="close" iconClass="bg-pink" />
                @endforeach
            @else
                <x-gt-button wire:click="clearFilter('{{ $key }}')" class="dark xs"
                    text="{{ $this->getActiveFilterLabel($key) }}: {{ $this->getActiveFilterValue($key, $value) }}"
                    icon="close" iconClass="bg-pink" />
            @endif
        @empty
            <p>No active filters.</p>
        @endforelse
    </div>

    <div class="bx-content py-1">
        <div class="flex gap">
            <div>
                {{-- multi-value --}}
                @foreach (\App\Models\Widget::STATUS as $key => $value)
                    <x-gt-button wire:click="setFilter('status', '{{ $key }}')" text="{{ $value }}"
                        @class([
                            'xs violet' => $this->isActiveFilter('status', $key),
                            'xs violet-outline' => !$this->isActiveFilter('status', $key),
                        ]) />
                @endforeach
            </div>
            <div>
                {{-- Single-value --}}
                @foreach ([1 => 'Active', 0 => 'Inactive'] as $state => $label)
                    <x-gt-button wire:click="setFilter('is_active', {{ $state }})" text="{{ $label }}"
                        @class([
                            'xs red' => $this->isActiveFilter('is_active', $state),
                            'xs red-outline' => !$this->isActiveFilter('is_active', $state),
                        ]) />
                @endforeach
            </div>
            <div>
                <x-gt-button.secondary wire:click="clearAllFilters()" text="Clear All" class="xs" />
            </div>
        </div>
    </div>
</div>
