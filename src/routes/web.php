<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('sobre',[HomeController::class, 'sobre'])->name('sobre');

Route::get('/produtos',[ProductsController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{slug}',[ProductsController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-\_]+')
    ->name('produtos.show');
