<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductsController extends Controller
{
    private array $products = [
        'cafeteira-eletrica' => [
            'nome' => 'Cafeteira Elétrica',
            'preco' => 189.90,
            'descricao' => 'Faz até 30 xícaras e mantém o café quente por 2 horas.',
        ],
        'jogo-de-panelas' => [
            'nome' => 'Jogo de Panelas Antiaderente',
            'preco' => 349.00,
            'descricao' => 'Cinco peças com tampa de vidro, para todo tipo de fogão.',
        ],
        'luminaria-de-mesa' => [
            'nome' => 'Luminária de Mesa LED',
            'preco' => 79.90,
            'descricao' => 'Três tons de luz e braço que dobra para qualquer lado.',
        ],
        'garrafa-termica' => [
            'nome' => 'Garrafa Térmica 1 Litro',
            'preco' => 64.50,
            'descricao' => 'Café quente por 12 horas, água gelada por 24.',
        ],
    ];

    public function index(): View
    {
        return view('products.index', [
            'products' => $this->products,
        ]);
    }

    public function show(string $slug): View
    {
        // Produto que não existe na lista: página 404
        abort_unless(isset($this->products[$slug]), 404);

        return view('products.show', [
            'slug' => $slug,
            'product' => $this->products[$slug],
        ]);
    }
}
