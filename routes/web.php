<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WarehouseLocationController;
use App\Http\Controllers\BusinessPartnerController;
use App\Http\Controllers\StockAdjustmentReasonController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\CustomerReturnController;
use App\Http\Controllers\SupplierReturnController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\InventorySnapshotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data Routes
    Route::resource('product-categories', ProductCategoryController::class);
    Route::resource('units', UnitController::class);
    Route::resource('products', ProductController::class);
    Route::resource('warehouses', WarehouseController::class);
    Route::resource('warehouses.locations', WarehouseLocationController::class);
    Route::resource('business-partners', BusinessPartnerController::class);
    Route::resource('stock-adjustment-reasons', StockAdjustmentReasonController::class);

    // Document Routes
    Route::resource('documents', DocumentController::class, ['except' => 'edit', 'update', 'create', 'store']);
    Route::post('documents/{document}/post', [DocumentController::class, 'post'])->name('documents.post');
    Route::post('documents/{document}/cancel', [DocumentController::class, 'cancel'])->name('documents.cancel');
    Route::get('documents/{document}/export', [ReportController::class, 'document_show'])->name('documents.export');

    // Receipt Routes
    Route::resource('receipts', ReceiptController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Issue Routes
    Route::resource('issues', IssueController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Adjustment Routes
    Route::resource('adjustments', AdjustmentController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Customer Return Routes
    Route::resource('customer-returns', CustomerReturnController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Supplier Return Routes
    Route::resource('supplier-returns', SupplierReturnController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Transfer Routes
    Route::resource('transfers', TransferController::class, ['only' => ['index', 'create', 'store', 'edit', 'update']]);

    // Inventory
    Route::get('inventory', [InventorySnapshotController::class, 'index'])->name('inventory.index');
    Route::get('inventory/generate-snapshot', [InventorySnapshotController::class, 'generate_snapshot'])->name('inventory.generate-snapshot');
    Route::get('inventory/products', [InventorySnapshotController::class, 'index_product'])->name('inventory.product.index');
    Route::get('inventory/warehouses', [InventorySnapshotController::class, 'index_warehouse'])->name('inventory.warehouse.index');
    Route::get('inventory/products/{id}', [InventorySnapshotController::class, 'inventory_product'])->name('inventory.product.show');
    Route::post('inventory/products/{id}/pdf', [InventorySnapshotController::class, 'inventory_product_pdf'])->name('inventory.product.pdf');
    Route::post('inventory/products/{id}/excel', [InventorySnapshotController::class, 'inventory_product_excel'])->name('inventory.product.excel');

    Route::get('inventory/warehouses/{id}', [InventorySnapshotController::class, 'inventory_warehouse'])->name('inventory.warehouse.show');
    Route::post('inventory/warehouses/{id}/pdf', [InventorySnapshotController::class, 'inventory_warehouse_pdf'])->name('inventory.warehouse.pdf');
    Route::post('inventory/warehouses/{id}/excel', [InventorySnapshotController::class, 'inventory_warehouse_excel'])->name('inventory.warehouse.excel');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/stock-movement-by-warehouse/create', [ReportController::class, 'create_stock_movement_by_warehouse'])->name('reports.stock-movement-by-warehouse.create');
    Route::post('reports/stock-movement-by-warehouse/show', [ReportController::class, 'generate_stock_movement_by_warehouse'])->name('reports.stock-movement-by-warehouse.show');
    Route::post('reports/stock-movement-by-warehouse/export/pdf', [ReportController::class, 'export_stock_movement_by_warehouse_pdf'])->name('reports.stock-movement-by-warehouse.export.pdf');
    Route::post('reports/stock-movement-by-warehouse/export/excel', [ReportController::class, 'export_stock_movement_by_warehouse_excel'])->name('reports.stock-movement-by-warehouse.export.excel');
    
    // User Add, only admin can add user
    Route::get('users/create', [RegisteredUserController::class, 'create'])->name('users.create');
    Route::get('users/', [UserController::class, 'index'])->name('users.index');
    Route::post('users/', [RegisteredUserController::class, 'store'])->name('users.store');

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
});

require __DIR__.'/auth.php';
