<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::resource('products', ProductController::class);

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/variations', function () {
    return view('variations.index');
})->name('variations');

Route::get('/contact', function() {
    return view('contact');
})->name('contact');