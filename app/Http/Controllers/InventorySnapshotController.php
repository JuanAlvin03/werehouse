<?php

namespace App\Http\Controllers;

use App\Models\InventorySnapshot;
use App\Models\Product;
use App\Models\Warehouse;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InventorySnapshotController extends Controller
{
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

    public function inventory_product($id): View
    {
        $product = Product::findOrFail($id);
        return view('inventory.products.show', [
            'product' => $product,
        ]);
    }

    public function inventory_warehouse($id): View
    {
        $warehouse = Warehouse::findOrFail($id);
        return view('inventory.warehouses.show', [
            'warehouse' => $warehouse,
        ]);
    }
}
