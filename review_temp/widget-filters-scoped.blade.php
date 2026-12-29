<div>
    <x-gt-button wire:click.prevent="$set('filterBy', 'pending')" text="Pending"
        @class(['xs teal', 'teal-outline' => $filterBy !== 'pending']) />
    <x-gt-button wire:click.prevent="$set('filterBy', 'active')" text="Active"
        @class(['xs teal', 'teal-outline' => $filterBy !== 'active']) />
    <x-gt-button wire:click.prevent="$set('filterBy', 'expired')" text="Expired"
        @class(['xs teal', 'teal-outline' => $filterBy !== 'expired']) />
</div>
