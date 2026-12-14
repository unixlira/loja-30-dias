<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(Request $request): View
    {
        // ?departamento=cozinha na URL filtra pelo slug da categoria; sem ele, lista tudo
        $department = $request->query('departamento');

        // Só os produtos ativos, já com a categoria de cada um, em ordem de nome
        $products = Product::with('category')
            ->where('active', true)
            ->when($department, function ($query, $slug) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $slug));
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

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
