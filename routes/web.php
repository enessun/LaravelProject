<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Models\Order;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/urunler', function () {
    $products = Product::all();
    return view('front.products', compact('products'));
})->name('front.products.index');

Route::get('/urunler/{product}', function (Product $product) {
    return view('front.product-detail', compact('product'));
})->name('front.products.show');

Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
Route::get('/sepet/ekle/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/sepet/sil/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/sepet/artir/{id}', [CartController::class, 'increase'])->name('cart.increase');
Route::get('/sepet/azalt/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::get('/siparis', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/siparis', [CartController::class, 'order'])->name('cart.order');
Route::get('/siparislerim', function () {
    $orders = Order::latest()->get();
    return view('front.orders', compact('orders'));
})->name('front.orders');

Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        $productCount = Product::count();
        $orderCount = Order::count();

        return view('admin.dashboard', compact('productCount', 'orderCount'));
    })->name('admin.dashboard');

    Route::get('/admin/orders', function () {
        $orders = Order::latest()->get();
        return view('admin.orders', compact('orders'));
    })->name('admin.orders');

    Route::resource('products', ProductController::class);
});