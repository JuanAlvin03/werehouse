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

        $start_date = null;
        $end_date = null;

        if ($this->request->product_id) {
            $snapshots = $snapshots->where('product_id', $this->request->product_id);
        }
        if ($this->request->start_date) {
            $snapshots = $snapshots->where('snapshot_date', '>=' , Carbon::parse($this->request->start_date));
            $start_date = Carbon::parse($this->request->start_date)->format('d F Y');
        }
        if ($this->request->end_date) {
            $snapshots = $snapshots->where('snapshot_date', '<=' , Carbon::parse($this->request->end_date));
            $end_date = Carbon::parse($this->request->end_date)->format('d F Y');
        }
        $snapshots = $snapshots->get();

        return view('exports.excel.inventory-snapshot-by-warehouse', [
            'warehouse' => $warehouse,
            'snapshots' => $snapshots,
            'print_date' => Carbon::now()->format('d F Y'),
            'start_date' => $start_date,
            'end_date' => $end_date,
        ]);
        
    }
}

?>