<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $titulo = "Bem-Vindo à Loja Ferrakora";

        // Os departamentos da loja, em ordem alfabética
        $categories = Category::orderBy('name')->get();

        // 8 produtos ativos sorteados para os destaques da semana
        $highlights = Product::with(['category', 'images'])
            ->where('active', true)
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('home.index', compact('titulo', 'categories', 'highlights'));
    }

    public function sobre(): View
    {
        return view('sobre');
    }
}
