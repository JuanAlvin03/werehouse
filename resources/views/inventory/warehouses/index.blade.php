<x-wms-layout title="Inventory By Warehouse">
    <x-page-header title="Inventory By Warehouse" subtitle="Inventory level in a warehouse"/>

    <x-panel>
        @if ($warehouses->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 text-xs uppercase tracking-[0.12em] text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">Code</th>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium">Location</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($warehouses as $warehouse)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $warehouse->code }}</td>
                                <td class="px-4 py-3">{{ $warehouse->name }}</td>
                                <td class="px-4 py-3">{{ $warehouse->address ?: '—' }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :value="$warehouse->is_active ? 'Active' : 'Inactive'" :tone="$warehouse->is_active ? 'success' : 'default'" />
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('inventory.warehouse.show', $warehouse) }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">View</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $warehouses->links() }}
            </div>
        @else
            <p class="text-sm text-slate-500">No warehouses found.</p>
        @endif
    </x-panel>
</x-wms-layout>
