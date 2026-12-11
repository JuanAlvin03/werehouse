<x-wms-layout title="Inventory">
    <x-page-header title="Inventory" {{-- subtitle="Create Reports" --}}>
        <x-slot:actions>
            <a href="{{ route('inventory.generate-snapshot') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-blue-700" title="Generate Inventory Snapshot">Generate Inventory Snapshot</a>
        </x-slot:actions>
    </x-page-header>

    <x-panel title="Inventory Viewing Option">
        <div class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-3">
            <div>
                <p class="text-sm font-medium text-slate-800">By Product</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('inventory.product.index') }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">View</a>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-800">By Warehouse</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('inventory.warehouse.index') }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">View</a>
            </div>
        </div>
    </x-panel>
</x-wms-layout>
