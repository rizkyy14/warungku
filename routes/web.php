<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/print', [DashboardController::class, 'printReport'])->name('reports.print');
    Route::post('/sales', [DashboardController::class, 'storeSale'])->name('sales.store');
    Route::post('/expenses', [DashboardController::class, 'storeExpense'])->name('expenses.store');
    Route::post('/products', [DashboardController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [DashboardController::class, 'updateProduct'])->name('products.update');
    Route::put('/products-bulk-update', [DashboardController::class, 'bulkUpdateProducts'])->name('products.bulkUpdate');
});

