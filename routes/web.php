<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

// Authentication Routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (require authentication)
Route::middleware(['web', 'auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management (Super Admin only)
    Route::resource('users', UserController::class);

    // Items Management (Admin Gudang + Super Admin)
    Route::resource('items', ItemController::class);
    Route::get('/items/{item}/barcode', [ItemController::class, 'generateBarcode'])->name('items.barcode');
    Route::post('/items/print-barcode', [ItemController::class, 'printBarcode'])->name('items.print.barcode');

    // Categories (All authenticated users)
    Route::resource('categories', CategoryController::class);

    // Suppliers (Admin Gudang + Super Admin)
    Route::resource('suppliers', SupplierController::class);

    // Stock Movements
    Route::get('/stock/in', [StockMovementController::class, 'stockIn'])->name('stock.in');
    Route::post('/stock/in', [StockMovementController::class, 'processStockIn'])->name('stock.in.process');
    Route::get('/stock/out', [StockMovementController::class, 'stockOut'])->name('stock.out');
    Route::post('/stock/out', [StockMovementController::class, 'processStockOut'])->name('stock.out.process');
    Route::get('/stock/history', [StockMovementController::class, 'history'])->name('stock.history');
    Route::post('/stock/adjust', [StockMovementController::class, 'adjustStock'])->name('stock.adjust');

    // Barcode Management
    Route::get('/barcode', [BarcodeController::class, 'index'])->name('barcode.index');
    Route::get('/barcode/bulk', [BarcodeController::class, 'bulkGenerate'])->name('barcode.bulk');
    Route::get('/barcode/scan', [BarcodeController::class, 'scan'])->name('barcode.scan');
    Route::post('/barcode/find', [BarcodeController::class, 'findByBarcode'])->name('barcode.find');
    Route::post('/barcode/update-stock', [BarcodeController::class, 'updateStockByBarcode'])->name('barcode.update.stock');
    Route::get('/barcode/{item}/generate', [BarcodeController::class, 'generateBarcode'])->name('barcode.generate');
    Route::post('/barcode/print', [BarcodeController::class, 'printBarcode'])->name('barcode.print');
    Route::post('/barcode/bulk-generate', [BarcodeController::class, 'processBulkGenerate'])->name('barcode.bulk.generate');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Stock Reports
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
    Route::get('/reports/low-stock', [ReportController::class, 'lowStockReport'])->name('reports.low-stock');
    Route::get('/reports/out-of-stock', [ReportController::class, 'outOfStockReport'])->name('reports.out-of-stock');

    // Movement Reports
    Route::get('/reports/stock-in', [ReportController::class, 'stockInReport'])->name('reports.stock-in');
    Route::get('/reports/stock-out', [ReportController::class, 'stockOutReport'])->name('reports.stock-out');
    Route::get('/reports/movement-summary', [ReportController::class, 'movementSummaryReport'])->name('reports.movement-summary');

    // Category Reports
    Route::get('/reports/by-category', [ReportController::class, 'reportByCategory'])->name('reports.by-category');
    Route::get('/reports/category-summary', [ReportController::class, 'categorySummaryReport'])->name('reports.category-summary');

    // Supplier Reports
    Route::get('/reports/by-supplier', [ReportController::class, 'reportBySupplier'])->name('reports.by-supplier');
    Route::get('/reports/supplier-performance', [ReportController::class, 'supplierPerformanceReport'])->name('reports.supplier-performance');

    // Financial Reports
    Route::get('/reports/inventory-value', [ReportController::class, 'inventoryValueReport'])->name('reports.inventory-value');
    Route::get('/reports/cost-analysis', [ReportController::class, 'costAnalysisReport'])->name('reports.cost-analysis');

    // Activity Reports
    Route::get('/reports/activity-log', [ReportController::class, 'activityLogReport'])->name('reports.activity-log');
    Route::get('/reports/user-activity', [ReportController::class, 'userActivityReport'])->name('reports.user-activity');

    // General Reports
    Route::get('/reports/movement', [ReportController::class, 'movementReport'])->name('reports.movement');
    Route::get('/reports/category', [ReportController::class, 'categoryReport'])->name('reports.category');

    // Activity Logs (Super Admin only)
    Route::resource('activity-logs', ActivityLogController::class)->only(['index']);

});
