<?php

namespace App\Exports;

use App\Models\InventorySnapshot;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Maatwebsite\Excel\Concerns\FromView;

class InventorySnapshotByWarehouseExport implements FromView
{

    protected $request;

    public function __construct(FormRequest $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $warehouse = Warehouse::findOrFail($this->request->warehouse_id);

        $snapshots = InventorySnapshot::where('warehouse_id', $warehouse->id);
        if ($this->request->product_id) {
            $snapshots = $snapshots->where('product_id', $this->request->product_id);
        }
        $snapshots = $snapshots->get();

        return view('exports.excel.inventory-snapshot-by-warehouse', [
            'warehouse' => $warehouse,
            'snapshots' => $snapshots,
            'print_date' => Carbon::now()->format('d F Y'),
        ]);
        
    }
}

?>