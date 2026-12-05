<?php

namespace App\Http\Controllers;

use App\Models\InventorySnapshot;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InventorySnapshotController extends Controller
{
    public function index(): View
    {
        $inventory_snapshots = InventorySnapshot::paginate(15);

        return view('inventory-snapshot.index', [
            //'units' => $units,
        ]);
    }

}
