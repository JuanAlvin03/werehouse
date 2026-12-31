<?php

namespace App\Http\Controllers;

use App\Exports\InventorySnapshotByProductExport;
use App\Exports\InventorySnapshotByWarehouseExport;
use App\Models\InventorySnapshot;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventorySnapshotService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InventorySnapshotController extends Controller
{
    protected InventorySnapshotService $inventorySnapshotService;

    public function __construct(InventorySnapshotService $inventorySnapshotService)
    {
        $this->inventorySnapshotService = $inventorySnapshotService;
    }
    public function index(): View
    {
        return view('inventory.index');
    }

    public function index_product(): View
    {
        return view('inventory.products.index', [
            'products' => Product::paginate(10),
        ]);
    }

    public function index_warehouse(): View
    {
        return view('inventory.warehouses.index', [
            'warehouses' => Warehouse::paginate(10),
        ]);
    }

    public function generate_snapshot() 
    {

        // ideally, this runs daily, using a cron job
        // so for first time, if there is no record, create new (by summing all the stock movements from the beginning to date before today)
        // if there is a record of latest, use that + sum of movement from that latest to current day (date before today)

        // one small problem, how to capture the qty reserved?
        // for now, just snapshot from the inventory, since we havent implemented the reserve functionality

        // get all inventory snapshots from the latest snapshot_date
        // query, from stock movements group by warehouse_id, location_id, product_id, sum(quantity) + qty_on_hand of snapshot_date or 0
        //          where date less than today AND (date more than snapshot_date) if set

        // after getting the needed records

        // loop through the collection
        // create inventory snapshot for each collection (warehouse, location, product, qty on hand, qty reserved = 0 for now i think, so dont have to query inventory)

        try {
            $this->inventorySnapshotService->generateDailySnapshot();

            return redirect()->route('inventory.index')
                ->with('success', "Inventory snapshot successfully created");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "Failed to create inventory snapshot: {$e->getMessage()}");
        }
    }

    public function inventory_product($id, Request $request): View
    {
        $product = Product::findOrFail($id);

        $snapshots = InventorySnapshot::where('product_id', $product->id);
        if ($request->warehouse_id) {
            $snapshots = $snapshots->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->start_date) {
            $snapshots = $snapshots->where('snapshot_date', '>=' , Carbon::parse($request->start_date));
        }
        if ($request->end_date) {
            $snapshots = $snapshots->where('snapshot_date', '<=' , Carbon::parse($request->end_date));
        }
        $snapshots = $snapshots->get();

        return view('inventory.products.show', [
            'product' => $product,
            'warehouses' => Warehouse::all(),
            'snapshots' => $snapshots,
            'warehouse_id' => $request->warehouse_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
    }

    public function inventory_product_pdf($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $start_date = null;
        $end_date = null;

        $snapshots = InventorySnapshot::where('product_id', $product->id);
        if ($request->warehouse_id) {
            $snapshots = $snapshots->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->start_date) {
            $snapshots = $snapshots->where('snapshot_date', '>=' , Carbon::parse($request->start_date));
            $start_date = Carbon::parse($request->start_date)->format('d F Y');
        }
        if ($request->end_date) {
            $snapshots = $snapshots->where('snapshot_date', '<=' , Carbon::parse($request->end_date));
            $end_date = Carbon::parse($request->end_date)->format('d F Y');
        }
        $snapshots = $snapshots->get();

        return PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
                ->loadView('exports.pdf.inventory-snapshot-by-product', [
                    'title' => $product->sku . '_inventory_snapshots',
                    'snapshots' => $snapshots,
                    'print_date' => Carbon::now()->format('d F Y'),
                    'product' => $product,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                ])
                ->setPaper('a4', 'potrait')
                ->stream($product->sku . '_inventory_snapshots' . '.pdf');
    }

    public function inventory_product_excel($id, FormRequest $request)
    {
        return Excel::download(new InventorySnapshotByProductExport($request),  $id . '_inventory_snapshot_' . time() . '.xlsx');
    }

    public function inventory_warehouse($id, Request $request): View
    {
        $warehouse = Warehouse::findOrFail($id);

        $snapshots = InventorySnapshot::where('warehouse_id', $warehouse->id);
        if ($request->product_id) {
            $snapshots = $snapshots->where('product_id', $request->product_id);
        }
        if ($request->start_date) {
            $snapshots = $snapshots->where('snapshot_date', '>=' , Carbon::parse($request->start_date));
        }
        if ($request->end_date) {
            $snapshots = $snapshots->where('snapshot_date', '<=' , Carbon::parse($request->end_date));
        }
        $snapshots = $snapshots->get();

        return view('inventory.warehouses.show', [
            'warehouse' => $warehouse,
            'products' => Product::all(),
            'snapshots' => $snapshots,
            'product_id' => $request->product_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
    }

    public function inventory_warehouse_pdf($id, Request $request)
    {
        $warehouse = Warehouse::findOrFail($id);
        $start_date = null;
        $end_date = null;

        $snapshots = InventorySnapshot::where('warehouse_id', $warehouse->id);
        if ($request->product_id) {
            $snapshots = $snapshots->where('product_id', $request->product_id);
        }
        if ($request->start_date) {
            $snapshots = $snapshots->where('snapshot_date', '>=' , Carbon::parse($request->start_date));
            $start_date = Carbon::parse($request->start_date)->format('d F Y');
        }
        if ($request->end_date) {
            $snapshots = $snapshots->where('snapshot_date', '<=' , Carbon::parse($request->end_date));
            $end_date = Carbon::parse($request->end_date)->format('d F Y');
        }
        $snapshots = $snapshots->get();

        return PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
                ->loadView('exports.pdf.inventory-snapshot-by-warehouse', [
                    'title' => $warehouse->name . '_inventory_snapshots',
                    'snapshots' => $snapshots,
                    'print_date' => Carbon::now()->format('d F Y'),
                    'warehouse' => $warehouse,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                ])
                ->setPaper('a4', 'potrait')
                ->stream($warehouse->name . '_inventory_snapshots' . '.pdf');
    }

    public function inventory_warehouse_excel($id, FormRequest $request)
    {
        return Excel::download(new InventorySnapshotByWarehouseExport($request),  $id . '_inventory_snapshot_' . time() . '.xlsx');
    }
}
