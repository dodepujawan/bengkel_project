<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/parts', [InventoryController::class, 'store'])->name('inventory.store');
    Route::put('/parts/{sparePart}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/parts/{sparePart}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::post('/parts/{sparePart}/movements', [InventoryController::class, 'storeMovement'])->name('inventory.movements.store');
    Route::post('/categories', [InventoryController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [InventoryController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [InventoryController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/suppliers', [InventoryController::class, 'storeSupplier'])->name('suppliers.store');
    Route::delete('/suppliers/{supplier}', [InventoryController::class, 'destroySupplier'])->name('suppliers.destroy');
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/debts', [PurchaseController::class, 'debts'])->name('debts.index');
    Route::post('/debts/{purchase}/payments', [PurchaseController::class, 'storePayment'])->name('debts.payments.store');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases/drafts', [PurchaseController::class, 'storeDraft'])->name('purchases.drafts.store');
    Route::put('/purchases/drafts/{purchase}', [PurchaseController::class, 'updateDraft'])->name('purchases.drafts.update');
    Route::delete('/purchases/drafts/{purchase}', [PurchaseController::class, 'destroyDraft'])->name('purchases.drafts.destroy');
    Route::post('/purchases/drafts/{purchase}/post', [PurchaseController::class, 'post'])->name('purchases.post');
    Route::get('/purchases/{purchase}/edit', [PurchaseController::class, 'editDraft'])->name('purchases.edit');
    Route::post('/purchases/{purchase}/payments', [PurchaseController::class, 'storePayment'])->name('purchases.payments.store');
    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
    Route::get('/sales/catalog/search', [SalesController::class, 'searchCatalog'])->name('sales.catalog.search');
    Route::get('/sales/create', [SalesController::class, 'create'])->name('sales.create');
    Route::post('/sales/drafts', [SalesController::class, 'storeDraft'])->name('sales.drafts.store');
    Route::put('/sales/drafts/{sale}', [SalesController::class, 'updateDraft'])->name('sales.drafts.update');
    Route::delete('/sales/drafts/{sale}', [SalesController::class, 'destroyDraft'])->name('sales.drafts.destroy');
    Route::post('/sales/drafts/{sale}/finish', [SalesController::class, 'finish'])->name('sales.finish');
    Route::get('/sales/{sale}/edit', [SalesController::class, 'editDraft'])->name('sales.edit');
    Route::get('/sales/{sale}', [SalesController::class, 'show'])->name('sales.show');
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::post('/services', [SalesController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [SalesController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [SalesController::class, 'destroyService'])->name('services.destroy');
});
