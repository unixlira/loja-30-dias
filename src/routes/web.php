<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('sobre',[HomeController::class, 'sobre'])->name('sobre');

Route::get('/produtos',[ProductsController::class, 'index'])->name('produtos.index');

// {product:slug}: o Laravel busca o produto pela coluna slug, e não pelo id
Route::get('/produtos/{product:slug}',[ProductsController::class, 'show'])
    ->where('product', '[A-Za-z0-9\-\_]+')
    ->name('produtos.show');

// Carrinho: aberto para todo mundo, logado ou não. O {product:slug} acha o produto pelo slug
Route::get('/carrinho', [CartController::class, 'index'])->name('carrinho.index');
Route::post('/carrinho/{product:slug}', [CartController::class, 'store'])->name('carrinho.store');
Route::patch('/carrinho/{product:slug}', [CartController::class, 'update'])->name('carrinho.update');
Route::delete('/carrinho/{product:slug}', [CartController::class, 'destroy'])->name('carrinho.destroy');

// Cadastro e login: só para quem NÃO está logado (guest)
Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [RegisterController::class, 'create'])->name('cadastro');
    Route::post('/cadastro', [RegisterController::class, 'store']);

    // O nome "login" é o que o middleware auth procura para mandar quem não entrou
    Route::get('/entrar', [LoginController::class, 'create'])->name('login');
    Route::post('/entrar', [LoginController::class, 'store']);

    // Esqueci minha senha: os nomes password.* são os que o Laravel usa no link do e-mail
    Route::get('/esqueci-senha', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/esqueci-senha', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('/redefinir-senha/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/redefinir-senha', [ResetPasswordController::class, 'store'])->name('password.update');
});

// Área do cliente: só para quem está logado (auth)
Route::middleware('auth')->group(function () {
    Route::get('/minha-conta', [AccountController::class, 'index'])->name('minha-conta');
    Route::post('/sair', [LoginController::class, 'destroy'])->name('sair');

    // Checkout: precisa estar logado (quem não está vai para o login e volta para cá)
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/pedidos/{order}', [CheckoutController::class, 'show'])->name('pedidos.show');
});
