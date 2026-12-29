    <x-gt-table>
        <x-slot:thead>
            <tr>
                <x-gt-table.th wire:click="sortBy('title')" sortable
                    :direction="$this->getSortDirection('title')"> title </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('code')" sortable
                    :direction="$this->getSortDirection('code')"> code </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('price')" sortable
                    :direction="$this->getSortDirection('price')"> price </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('published_at')" class="tac"> published </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('status')" class="tac"> status </x-gt-table.th>
                <x-gt-table.th wire:click="sortBy('active')" class="tac"> Active </x-gt-table.th>
                <th></th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @forelse($items as $item)
                <tr wire:key="{{ $item->id }}">
                    <td> <img src="{{ $item->featuredImageUrl() }}" alt="{{ $item->title }}" class="max-w-4"> </td>
                    <td>
                        {{ Str::limit($item->title, 70) }}
                        <div class="flex-col">
                            <small><strong>Category</strong>: {{ \App\Models\Widget::CATEGORIES[$item->category] ?? 'none' }}</small>
                            <small><strong>Slug: </strong>{{ $item->slug }} </small>
                            <small><strong>Code: </strong>{{ $item->code }} </small>
                            <small><strong>Started: </strong>{{ $item->started_at }} </small>
                        </div>
                    </td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td class="tac">
                        <div class="rounded inline-flex items-center bdr font-semibold txt-xs pxy-025
                            {{ $item->status()->backgroundColor() }} 
                            {{ $item->status()->textColor() }} 
                            {{ $item->status()->borderColor() }}">
                            {{ $item->status()->label() }}
                        </div>
                        <div>
                            <small>{{ $item->original_published_at }}</small>
                        </div>
                    </td>
                    <td class="tac">
                        {{ \App\Models\Widget::STATUS[$item->status] }}
                    </td>
                    <td class="tac">
                        @if ($item->is_active)
                            <x-gt-icon name="check-circle" class="wh-1-5 txt-green-400" />
                        @else
                            <x-gt-icon name="x-circle" class="wh-1-5 txt-red-400" />
                        @endif
                    </td>
                    <td class="tar whitespace-nowrap">
                        <x-gt-button.base wire:click="$dispatchTo('widget-create-edit', 'edit-model', { id: {{ $item->id }} })"
                            icon="pencil-square" class="txt-gray-400 hover:txt-gray-500" />
                        <x-gt-button.base wire:click="$set('selectedId', {{ $item->id }})"
                            icon="trash" class="txt-red-400 hover:txt-red-500" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="tac pxy" colspan="10">No records found...</td>
                </tr>
            @endforelse
        </x-slot:tbody>
    </x-gt-table>
