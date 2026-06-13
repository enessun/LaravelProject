<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/urunler', function () {
    $products = Product::all();
    return view('front.products', compact('products'));
})->name('front.products.index');

Route::get('/urunler/{product}', function (Product $product) {
    return view('front.product-detail', compact('product'));
})->name('front.products.show');

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::resource('products', ProductController::class);