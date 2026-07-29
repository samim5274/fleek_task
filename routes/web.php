<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\PurchaseOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('products')->group(function() {
        Route::get('/', [ProductController::class, 'index'])->name('product-list');
        Route::get('/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/', [ProductController::class, 'store'])->name('products.store');        
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    Route::prefix('suppliers')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('supplier-list');
        Route::get('/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });

    Route::prefix('requisitions')->group(function () {
        Route::get('/', [PurchaseRequisitionController::class, 'index'])->name('create-requisition');
        Route::post('/add-item', [PurchaseRequisitionController::class, 'addItem'])->name('add.item');
        Route::delete('/item-delete/{id}', [PurchaseRequisitionController::class, 'deleteItem'])->name('requisition.item.destroy');
        Route::post('/', [PurchaseRequisitionController::class, 'confirmRequisition'])->name('confirm.purchase.requisition');
        Route::get('/show/{id}', [PurchaseRequisitionController::class, 'show'])->name('purchase-requisitions.show');
        Route::delete('/delete/{id}/requisiton/', [PurchaseRequisitionController::class, 'destroy'])->name('purchase-requisitions.destroy');
        Route::patch('/update/status/{id}', [PurchaseRequisitionController::class, 'statusUpdate'])->name('purchase-requisitions.update-status');
    });

    Route::prefix('purchase/order')->group(function() {
        Route::get('/', [PurchaseOrderController::class, 'index'])->name('purchase-order');
        Route::get('/show/{id}', [PurchaseOrderController::class, 'show'])->name('order-requisitions.show');
        Route::post('/confirm/order/{requisition_no}', [PurchaseOrderController::class, 'confirmOrder'])->name('confirm-purchase-order');
        Route::get('/list', [PurchaseOrderController::class, 'orderList'])->name('purchase-requisition-list');
        Route::delete('/{id}', [PurchaseOrderController::class, 'delete'])->name('purchase-orders.destroy');
    });
});

require __DIR__.'/auth.php';
