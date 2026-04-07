<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🏠 Dashboard
Route::get('/', function () {
    $totalProducts = Product::count();
    $totalCategories = Category::count();
    $latestProducts = Product::latest()->take(5)->get();

    return view('dashboard', compact(
        'totalProducts',
        'totalCategories',
        'latestProducts'
    ));
});

// 📦 CRUD Product
Route::resource('products', ProductController::class);