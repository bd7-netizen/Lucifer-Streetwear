<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/lookbook', 'pages.lookbook')->name('lookbook');

Route::get('/products/category/{category}', [ProductController::class, 'category'])
    ->whereIn('category', ['hoodies', 'tees', 'outerwear', 'bottoms', 'accessories'])
    ->name('products.category');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
