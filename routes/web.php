<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/shop', [ProductController::class, 'shop'])->name('shop');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// السلة
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// ===================================
// Checkout & User Orders (محمية للمسجلين)
// ===================================
Route::middleware(['auth', 'verified'])->group(function () {

    // صفحة إتمام الطلب (Checkout)
    Route::get('/checkout', [OrderController::class, 'create'])->name('orders.create'); // <--- هذا هو المسار المفقود
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');

    // عرض الطلبات السابقة
    Route::get('/my-orders', [OrderController::class, 'index'])->name('my.orders');
    Route::get('/my-orders/{id}', [OrderController::class, 'show'])->name('my.orders.show');
});

// =============================================
// منطقة المسؤول (Admin Dashboard Routes)
// =============================================
Route::middleware(['auth', 'verified', AdminMiddleware::class])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // إدارة الطلبات
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{id}', [AdminOrderController::class, 'update'])->name('admin.orders.update');

    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubcategoryController::class);
    Route::resource('products', ProductController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
