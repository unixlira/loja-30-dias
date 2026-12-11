<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(): View
    {
        // Só os produtos ativos, já com a categoria de cada um, em ordem de nome
        $products = Product::with('category')
            ->where('active', true)
            ->orderBy('name')
            ->paginate(12);

        return view('products.index', [
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        // O Laravel busca o produto pelo id da URL; se não existir, dá 404 sozinho
        return view('products.show', [
            'product' => $product,
        ]);
    }
}
