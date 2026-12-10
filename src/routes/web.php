<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('sobre',[HomeController::class, 'sobre'])->name('sobre');

Route::get('/produtos',[ProductsController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{product}',[ProductsController::class, 'show'])
    ->where('product', '[A-Za-z0-9\-\_]+')
    ->name('produtos.show');
