<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InventorySnapshotController extends Controller
{
    public function index(): View
    {
        //$units = Unit::paginate(15);

        return view('dashboard', [
            //'units' => $units,
        ]);
    }

}
