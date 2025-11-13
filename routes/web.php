<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::GET('/products', [ProductController::class, 'index'])->name(name: 'products.index');
Route::GET('/products/create', [ProductController::class , 'create'])->name(name: 'products.create');
Route::POST('/products', [ProductController::class, 'store'])->name(name: 'products.store');
Route::GET('/products/{product}', [ProductController::class, 'show'])->name(name: 'products.show');
Route::GET('/products/{product}/edit', [ProductController::class , 'edit'])->name(name: 'products.edit');
Route::PUT('/products/{prdouct}', [ProductController::class, 'update'])->name(name: 'products.update');
Route::DELETE('/products/{prdouct}', [ProductController::class, 'destroy'])->name(name: 'products.destroy');