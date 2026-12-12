<x-wms-layout title="Inventory snapshots of a product">
    <x-page-header title="{{ $product->name }}" subtitle="{{ $product->sku }}">
        <x-slot:actions>
            <a href="{{ route('products.show', $product) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Product Detail</a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4 mb-6">
        <x-stat-card label="Current Available Quantity" value="{{ $product->inventories->sum('quantity_on_hand') }}" tone="success" icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9zm8 3.5 8-4.5M12 11v10" /></svg>' />
        <x-stat-card label="Current Reserved Quantity" value="{{ $product->inventories->sum('quantity_reserved') }}" tone="warning" icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.5 20V8.5L12 4l8.5 4.5V20M7 10h10M7 14h10M7 18h10" /></svg>' />
    </div>

    <div class="grid gap-6 mt-6">
        <!-- Inventories -->
        {{-- Display the snapshots of this product, i think need to be able to filter by warehouse (using ?query={id} in the link ) (possibly location once implemented) --}}
        <x-panel title="Inventory Snapshots">
            @if ($product->inventorySnapshots->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500">Warehouse</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500">Date</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500 text-right">Qty On Hand</th>
                                <th class="px-4 py-3 font-medium text-xs text-slate-500 text-right">Qty Reserved</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($product->inventorySnapshots as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->warehouse?->name }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->snapshot_date /*->format('M d, Y')*/ }}</td>
                                    <td class="px-4 py-3 text-right font-medium">{{ number_format($item->quantity_on_hand, 3) }}</td>
                                    <td class="px-4 py-3 text-right font-medium">{{ number_format($item->quantity_reserved, 3) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-slate-500">There is no inventory snapshot for this product.</p>
            @endif
        </x-panel>
    </div>
</x-wms-layout>
