<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // O Laravel cria o Cart e entrega aqui sozinho (injeção de dependência)
    public function __construct(private Cart $cart)
    {
    }

    // A página do carrinho
    public function index()
    {
        $items = $this->cart->items();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
        ]);
    }

    // Adicionar: vem do botão da página do produto
    public function store(Request $request, Product $product)
    {
        // Produto desligado ou sem estoque não entra
        abort_unless($product->active && $product->stock > 0, 404);

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->cart->add($product, $data['quantity'] ?? 1);

        return redirect()->route('carrinho.index')
            ->with('sucesso', $product->name . ' foi para o carrinho.');
    }

    // Mudar a quantidade (os botões − e +)
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($product, $data['quantity']);

        return redirect()->route('carrinho.index');
    }

    // Remover o item
    public function destroy(Product $product)
    {
        $this->cart->remove($product);

        return redirect()->route('carrinho.index')
            ->with('sucesso', $product->name . ' saiu do carrinho.');
    }
}
