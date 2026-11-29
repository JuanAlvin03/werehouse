<?php

namespace App\Exports;

use App\Models\StockMovement;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Maatwebsite\Excel\Concerns\FromView;

class StockMovementByWarehouseExport implements FromView
{

    protected $request;

    public function __construct(FormRequest $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $warehouse = Warehouse::findOrFail($this->request->warehouse_id);
        $start_date = Carbon::parse($this->request->start_date);
        $end_date = Carbon::parse($this->request->end_date);
        $stock_movements = StockMovement::selectRaw('product_id, SUM(CASE WHEN quantity > 0 THEN quantity ELSE 0 END) AS qty_in, SUM(CASE WHEN quantity <= 0 THEN quantity ELSE 0 END) AS qty_out')
            ->where('movement_date', '>=', Carbon::parse($this->request->start_date))
            ->where('movement_date', '<=', Carbon::parse($this->request->end_date))
            ->where('warehouse_id', $warehouse->id)
            ->groupBy('product_id')
            ->get();

        return view('exports.excel.stock-movement-by-warehouse', [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'warehouse' => $warehouse,
            'stock_movements' => $stock_movements,
        ]);
        
    }
}

?>