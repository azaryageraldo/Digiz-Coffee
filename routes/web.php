<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\CartController;
use Illuminate\Support\Facades\Route;

// Customer Routes (Public - No Auth Required)
Route::prefix('menu')->name('customer.')->group(function () {
    Route::get('/', [CustomerMenuController::class, 'index'])->name('menu.index');
    
    // Dedicated Cart Page (must be before dynamic route)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // Cart Routes
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
    
    // Dynamic menu detail route (must be after specific routes)
    Route::get('/{menu}', [CustomerMenuController::class, 'show'])->name('menu.show');
    
    // Checkout Route
    Route::get('/checkout', function() {
        return view('customer.checkout.index');
    })->name('checkout');
    
    // Placeholder for order history route
    Route::get('/orders/history', function() {
        return view('customer.orders.history');
    })->name('orders.history');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Category Management
    Route::resource('categories', CategoryController::class);
    
    // Menu Management
    Route::resource('menus', MenuController::class);
    Route::post('menus/{menu}/toggle-status', [MenuController::class, 'toggleStatus'])->name('menus.toggle-status');
    
    // Order Management
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
    
    // Payment Management
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    
    // Table Management
    Route::resource('tables', TableController::class);
    Route::get('tables/{table}/print-barcode', [TableController::class, 'printBarcode'])->name('tables.print-barcode');
    Route::get('tables-print-all', [TableController::class, 'printAllBarcodes'])->name('tables.print-all-barcodes');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/transaction', [ReportController::class, 'transactionReport'])->name('reports.transaction');
    Route::get('reports/order', [ReportController::class, 'orderReport'])->name('reports.order');
    Route::get('reports/best-selling', [ReportController::class, 'bestSellingMenu'])->name('reports.best-selling');
    Route::get('reports/transaction/pdf', [ReportController::class, 'exportTransactionPDF'])->name('reports.transaction.pdf');
    Route::get('reports/order/pdf', [ReportController::class, 'exportOrderPDF'])->name('reports.order.pdf');
    Route::get('reports/best-selling/pdf', [ReportController::class, 'exportBestSellingPDF'])->name('reports.best-selling.pdf');
    
    // User Management
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
