<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\TableAccessController;
use Illuminate\Support\Facades\Route;

// Table Access Routes (Public - QR Code Scanning)
Route::get('/table/{barcode}', [TableAccessController::class, 'validateTable'])->name('table.access');
Route::get('/table-unavailable', function() {
    return view('customer.table-unavailable');
})->name('table.unavailable');
Route::get('/clear-table-session', [TableAccessController::class, 'clearSession'])->name('table.clear');

// Customer Routes (Require Table Session via QR Code)
Route::prefix('menu')->name('customer.')->middleware('table.access')->group(function () {
    Route::get('/', [CustomerMenuController::class, 'index'])->name('menu.index');
    
    // Dedicated Cart Page (must be before dynamic route)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // Cart Routes
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
    
    // Checkout Routes (must be before dynamic route)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    
    // Order History Routes (must be before dynamic route)
    Route::get('/orders/history', [CustomerOrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/data', [CustomerOrderController::class, 'data'])->name('orders.data');
    
    // Dynamic menu detail route (MUST be LAST - catches all other /menu/{anything})
    Route::get('/{menu}', [CustomerMenuController::class, 'show'])->name('menu.show');
});

// Payment Callback Routes (Outside middleware - for Midtrans)
Route::post('/payment/notification', [CheckoutController::class, 'callback'])->name('payment.notification');
Route::get('/payment/finish', [CheckoutController::class, 'finish'])->name('payment.finish');
Route::get('/payment/unfinish', [CheckoutController::class, 'unfinish'])->name('payment.unfinish');
Route::get('/payment/error', [CheckoutController::class, 'error'])->name('payment.error');

// Root route - redirect to table unavailable with instructions
Route::get('/', function () {
    return redirect()->route('table.unavailable')
        ->with('info', 'Silakan scan QR Code pada meja Anda untuk memulai.');
});

// Dashboard - redirect to admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Menu Management
    Route::resource('menus', MenuController::class);
    Route::post('menus/{menu}/toggle-status', [MenuController::class, 'toggleStatus'])->name('menus.toggle-status');

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Order Management
    Route::resource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');

    // Table Management
    Route::resource('tables', TableController::class);
    Route::post('tables/{table}/toggle-status', [TableController::class, 'toggleStatus'])->name('tables.toggle-status');
    Route::get('tables/{table}/print-barcode', [TableController::class, 'printBarcode'])->name('tables.print-barcode');
    Route::get('tables-print-all', [TableController::class, 'printAllBarcodes'])->name('tables.print-all-barcodes');

    // Payment Management
    Route::resource('payments', PaymentController::class);
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    // User Management
    Route::resource('users', UserController::class);

    // Reports
    Route::get('/reports/transaction', [ReportController::class, 'transactionReport'])->name('reports.transaction');
    Route::get('/reports/order', [ReportController::class, 'orderReport'])->name('reports.order');
    Route::get('/reports/best-selling', [ReportController::class, 'bestSellingMenu'])->name('reports.best-selling');
    Route::get('/reports/sales', [ReportController::class, 'orderReport'])->name('reports.sales');
    
    // Report PDF Exports
    Route::get('/reports/transaction/pdf', [ReportController::class, 'exportTransactionPDF'])->name('reports.transaction.pdf');
    Route::get('/reports/order/pdf', [ReportController::class, 'exportOrderPDF'])->name('reports.order.pdf');
    Route::get('/reports/best-selling/pdf', [ReportController::class, 'exportBestSellingPDF'])->name('reports.best-selling.pdf');
});

require __DIR__.'/auth.php';
