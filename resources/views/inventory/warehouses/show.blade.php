<x-wms-layout title="Inventory snapshots of a warehouse">
    <x-page-header title="{{ $warehouse->name }}" subtitle="{{ $warehouse->address }}">
        <x-slot:actions>
            <a href="{{ route('warehouses.show', $warehouse) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Warehouse Detail</a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 mt-6">
        <!-- Inventories -->
        {{-- Display the snapshots of this warehouse, i think need to be able to filter by product (using ?query={id} in the link )--}}
        <x-panel title="Inventories">
            @if ($warehouse->inventorySnapshots->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500">Product</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500">Date</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500 text-right">Qty On Hand</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500 text-right">Qty Reserved</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($warehouse->inventorySnapshots as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->product?->name }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->snapshot_date }}</td>
                                    <td class="px-4 py-3 text-right font-medium">{{ number_format($item->quantity_on_hand, 3) }}</td>
                                    <td class="px-4 py-3 text-right font-medium">{{ number_format($item->quantity_reserved, 3) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-slate-500">There is no stock for this warehouse.</p>
            @endif
        </x-panel>
    </div>
</x-wms-layout>
