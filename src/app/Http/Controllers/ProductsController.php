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

        // ?busca=panela: o texto digitado no campo de busca do topo, sem espaços nas pontas
        $search = trim((string) $request->query('busca'));

        // Só os produtos ativos, já com a categoria de cada um, em ordem de nome
        // with: a categoria e as fotos vêm junto, sem uma consulta por card
        $products = Product::with(['category', 'images'])
            ->where('active', true)
            ->when($department, function ($query, $slug) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $slug));
            })
            // A busca procura no nome e na descrição. O where com função agrupa os dois
            // entre parênteses: (nome LIKE ... OR descrição LIKE ...) AND active = 1
            ->when($search, function ($query, $term) {
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function show(Product $product): View
    {
        // O Laravel busca o produto pelo slug da URL; se não existir, dá 404 sozinho.
        // Produto desligado também dá 404, mesmo digitando o endereço
        abort_unless($product->active, 404);

        // As fotos do produto, na ordem da galeria: só o endereço de cada uma
        $images = $product->images->map(fn ($image) => $image->url())->all();

        // Produto ainda sem foto? As fotos de exemplo seguram a galeria
        if (empty($images)) {
            $images = [
                asset('img/exemplo/foto-1.svg'),
                asset('img/exemplo/foto-2.svg'),
                asset('img/exemplo/foto-3.svg'),
            ];
        }

        // Veja também: até 4 produtos ativos do mesmo departamento, menos este
        $related = Product::with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('active', true)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'images' => $images,
            'related' => $related,
        ]);
    }
}
