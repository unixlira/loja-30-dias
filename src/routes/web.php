<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('sobre',[HomeController::class, 'sobre'])->name('sobre');

Route::get('/produtos',[ProductsController::class, 'index'])->name('produtos.index');

// {product:slug}: o Laravel busca o produto pela coluna slug, e não pelo id
Route::get('/produtos/{product:slug}',[ProductsController::class, 'show'])
    ->where('product', '[A-Za-z0-9\-\_]+')
    ->name('produtos.show');
