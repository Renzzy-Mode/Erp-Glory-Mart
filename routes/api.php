<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductPriceController;
use App\Http\Controllers\Api\ProductReviewController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SalesController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view');
    Route::put('/roles/{role}/permissions', [RoleController::class, 'syncPermissions'])->middleware('permission:roles.manage');

    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.update');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:users.view');

    // Master Data
    Route::get('/locations', [LocationController::class, 'index']);
    Route::post('/locations', [LocationController::class, 'store'])->middleware('permission:master.manage');
    Route::put('/locations/{location}', [LocationController::class, 'update'])->middleware('permission:master.manage');

    Route::get('/categories', [CategoryController::class, 'index'])->middleware('permission:master.view');
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('permission:master.manage');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->middleware('permission:master.manage');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:master.manage');

    Route::get('/products', [ProductController::class, 'index'])->middleware('permission:master.view');
    Route::post('/products', [ProductController::class, 'store'])->middleware('permission:master.manage');
    Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('permission:master.view');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('permission:master.manage');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:master.manage');

    Route::get('/suppliers', [SupplierController::class, 'index'])->middleware('permission:master.view');
    Route::post('/suppliers', [SupplierController::class, 'store'])->middleware('permission:master.manage');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('permission:master.view');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('permission:master.manage');
    Route::post('/suppliers/{supplier}/prices', [SupplierController::class, 'storePrice'])->middleware('permission:master.manage');

    Route::get('/customers', [CustomerController::class, 'index'])->middleware('permission:crm.view');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('permission:crm.manage');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:crm.view');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('permission:crm.manage');
    Route::post('/customers/{customer}/branches', [CustomerController::class, 'storeBranch'])->middleware('permission:crm.manage');
    Route::post('/customers/{customer}/contacts', [CustomerController::class, 'storeContact'])->middleware('permission:crm.manage');
    Route::get('/customers/{customer}/history', [CustomerController::class, 'history'])->middleware('permission:crm.view');

    Route::get('/product-reviews', [ProductReviewController::class, 'index'])->middleware('permission:crm.view');
    Route::post('/product-reviews', [ProductReviewController::class, 'store'])->middleware('permission:crm.manage');
    Route::patch('/product-reviews/{productReview}/visibility', [ProductReviewController::class, 'toggleVisibility'])->middleware('permission:crm.manage');

    Route::get('/product-prices', [ProductPriceController::class, 'index'])->middleware('permission:master.view');
    Route::post('/product-prices', [ProductPriceController::class, 'store'])->middleware('permission:master.manage');
    Route::post('/product-prices/{productPrice}/approve', [ProductPriceController::class, 'approve'])->middleware('permission:reports.view');

    // Purchasing & SCM
    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->middleware('permission:purchasing.view');
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->middleware('permission:purchasing.create');
    Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->middleware('permission:purchasing.view');
    Route::post('/purchase-orders/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])->middleware('permission:purchasing.approve');
    Route::post('/goods-receipts', [PurchaseOrderController::class, 'receive'])->middleware('permission:inventory.receive');

    // Inventory & Stock Control
    Route::get('/stocks', [InventoryController::class, 'stocks'])->middleware('permission:inventory.view');
    Route::put('/stocks/{stock}/min-stock', [InventoryController::class, 'updateMinStock'])->middleware('permission:inventory.adjust');
    Route::get('/stock-movements', [InventoryController::class, 'movements'])->middleware('permission:inventory.view');
    Route::post('/stocks/adjust', [InventoryController::class, 'adjust'])->middleware('permission:inventory.adjust');

    // Sales & Invoices
    Route::get('/sales-orders', [SalesController::class, 'index'])->middleware('permission:sales.view');
    Route::post('/sales-orders', [SalesController::class, 'store'])->middleware('permission:sales.create');
    Route::get('/sales-orders/{salesOrder}', [SalesController::class, 'show'])->middleware('permission:sales.view');

    Route::get('/invoices', [InvoiceController::class, 'index'])->middleware('permission:invoices.view');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->middleware('permission:invoices.view');
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->middleware('permission:invoices.view');
    Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'pay'])->middleware('permission:invoices.create');

    // Dashboard & 6 Laporan Resmi
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->middleware('permission:reports.view');
    Route::get('/reports/stocks', [ReportController::class, 'stockReport'])->middleware('permission:reports.view');
    Route::get('/reports/purchasing', [ReportController::class, 'purchasingReport'])->middleware('permission:reports.view');
    Route::get('/reports/customers-prices', [ReportController::class, 'customerPriceReport'])->middleware('permission:reports.view');
    Route::get('/reports/reviews', [ReportController::class, 'reviewReport'])->middleware('permission:reports.view');
    Route::get('/reports/sales-margin', [ReportController::class, 'salesMarginReport'])->middleware('permission:reports.view');
    Route::get('/reports/{type}/export', [ReportController::class, 'export'])->middleware('permission:reports.view');
});
