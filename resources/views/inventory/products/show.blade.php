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

    {{-- Filter Form --}}
    <div class="grid gap-6 mt-6">
        <x-panel title="Filter Inventory Records">
            <form action="{{ route('inventory.product.show', $product) }}" method="GET">
                <div class="grid gap-5 md:grid-cols-3">
                    <x-form-field label="Warehouse" for="warehouse_id">
                        <select id="warehouse_id" name="warehouse_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                            <option value="">Select warehouse</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ $warehouse_id == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->code }} - {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </x-form-field>

                    <x-form-field label="Start date" for="start_date">
                        <input type="date" id="start_date" name="start_date" value="{{ $start_date }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        @error('start_date') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </x-form-field>

                    <x-form-field label="End date" for="end_date" class="md:col-span-2">
                        <input type="date" id="end_date" name="end_date" value="{{ $end_date }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        @error('end_date') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </x-form-field>                    
                </div>
                <div class="flex items-center justify-end gap-3 pt-4 border-slate-200">
                    <a href="{{ route('inventory.product.show', $product) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
                    <x-primary-button>Filter</x-primary-button>
                </div>
            </form>
            <form action="{{ route('inventory.product.excel', $product) }}" method="POST" style="display: inline;">
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input type="hidden" name="warehouse_id" value="{{$warehouse_id}}">
                <input type="hidden" name="start_date" value="{{$start_date}}">
                <input type="hidden" name="end_date" value="{{$end_date}}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Export to Excel
                </button>
            </form>
            <form action="{{ route('inventory.product.pdf', $product) }}" method="POST" style="display: inline;">
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input type="hidden" name="warehouse_id" value="{{$warehouse_id}}">
                <input type="hidden" name="start_date" value="{{$start_date}}">
                <input type="hidden" name="end_date" value="{{$end_date}}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Export to PDF
                </button>
            </form>
        </x-panel>
    </div>

    <div class="grid gap-6 mt-6">
        <!-- Inventories -->
        <x-panel title="Inventory Snapshots">
            @if ($snapshots->count())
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
                            @foreach ($snapshots as $item)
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
