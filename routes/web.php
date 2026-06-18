<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\ProfileController; // <-- Added
use Illuminate\Support\Facades\Auth;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Custom authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);
    // Categories
    Route::resource('categories', CategoryController::class);
    // Suppliers
    Route::resource('suppliers', SupplierController::class);
    // Purchases
    Route::resource('purchases', PurchaseController::class)->except(['edit', 'update', 'destroy']);
    // Sales
    Route::get('/sales/pos', [SaleController::class, 'pos'])->name('sales.pos');
    Route::resource('sales', SaleController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/low-stock', [ReportController::class, 'lowStock'])->name('low-stock');
        Route::get('/expiring', [ReportController::class, 'expiring'])->name('expiring');
        Route::get('/profit', [ReportController::class, 'profit'])->name('profit');
    });

    // Admin only – user management
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Profile settings (password change) – added
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.settings');
    Route::put('/settings/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // API routes for Ajax
    Route::get('/api/products/search', [ProductApiController::class, 'search'])->name('api.products.search');
});

// Fallback
Route::fallback(fn() => view('errors.404'));
