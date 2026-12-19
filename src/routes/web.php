<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('sobre',[HomeController::class, 'sobre'])->name('sobre');

Route::get('/produtos',[ProductsController::class, 'index'])->name('produtos.index');

// {product:slug}: o Laravel busca o produto pela coluna slug, e não pelo id
Route::get('/produtos/{product:slug}',[ProductsController::class, 'show'])
    ->where('product', '[A-Za-z0-9\-\_]+')
    ->name('produtos.show');

// Cadastro e login: só para quem NÃO está logado (guest)
Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [RegisterController::class, 'create'])->name('cadastro');
    Route::post('/cadastro', [RegisterController::class, 'store']);

    // O nome "login" é o que o middleware auth procura para mandar quem não entrou
    Route::get('/entrar', [LoginController::class, 'create'])->name('login');
    Route::post('/entrar', [LoginController::class, 'store']);
});

// Área do cliente: só para quem está logado (auth)
Route::middleware('auth')->group(function () {
    Route::get('/minha-conta', [AccountController::class, 'index'])->name('minha-conta');
    Route::post('/sair', [LoginController::class, 'destroy'])->name('sair');
});
