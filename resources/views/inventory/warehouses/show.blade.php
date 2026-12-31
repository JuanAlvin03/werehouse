<x-wms-layout title="Inventory snapshots of a warehouse">
    <x-page-header title="{{ $warehouse->name }}" subtitle="{{ $warehouse->address }}">
        <x-slot:actions>
            <a href="{{ route('warehouses.show', $warehouse) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Warehouse Detail</a>
        </x-slot:actions>
    </x-page-header>

    {{-- Filter Form --}}
    <div class="grid gap-6 mt-6">
        <x-panel title="Filter Inventory Records">
            <form action="{{ route('inventory.warehouse.show', $warehouse) }}" method="GET">
                <div class="grid gap-5 md:grid-cols-3">
                    <x-form-field label="Product" for="product_id">
                        <select id="product_id" name="product_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                            <option value="">Select product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ $product_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->sku }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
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
                    <a href="{{ route('inventory.warehouse.show', $warehouse) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
                    <x-primary-button>Filter</x-primary-button>
                </div>
            </form>
            <form action="{{ route('inventory.warehouse.excel', $warehouse) }}" method="POST" style="display: inline;">
                <input type="hidden" name="product_id" value="{{$product_id}}">
                <input type="hidden" name="warehouse_id" value="{{$warehouse->id}}">
                <input type="hidden" name="start_date" value="{{$start_date}}">
                <input type="hidden" name="end_date" value="{{$end_date}}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Export to Excel
                </button>
            </form>
            <form action="{{ route('inventory.warehouse.pdf', $warehouse) }}" method="POST" style="display: inline;">
                <input type="hidden" name="product_id" value="{{$product_id}}">
                <input type="hidden" name="warehouse_id" value="{{$warehouse->id}}">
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
        <x-panel title="Inventories">
            @if ($snapshots->count())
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
                            @foreach ($snapshots as $item)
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
