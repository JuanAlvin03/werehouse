<?php

namespace App\Exports;

use App\Models\InventorySnapshot;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Maatwebsite\Excel\Concerns\FromView;

class InventorySnapshotByProductExport implements FromView
{

    protected $request;

    public function __construct(FormRequest $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $product = Product::findOrFail($this->request->product_id);

        $snapshots = InventorySnapshot::where('product_id', $product->id);
        if ($this->request->warehouse_id) {
            $snapshots = $snapshots->where('warehouse_id', $this->request->warehouse_id);
        }
        $snapshots = $snapshots->get();

        return view('exports.excel.inventory-snapshot-by-product', [
            'product' => $product,
            'snapshots' => $snapshots,
            'print_date' => Carbon::now()->format('d F Y'),
        ]);
        
    }
}

?>