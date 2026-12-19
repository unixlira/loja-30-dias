<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Frete grátis a partir de R$ 150 (a mesma regra do selo da vitrine)
    private const FREE_SHIPPING_FROM = 150;
    private const SHIPPING = 19.90;

    public function __construct(private Cart $cart)
    {
    }

    // A tela de checkout: endereço à esquerda, resumo à direita
    public function create(Request $request)
    {
        $items = $this->cart->items();

        // Carrinho vazio não tem o que finalizar
        if ($items->isEmpty()) {
            return redirect()->route('carrinho.index');
        }

        $subtotal = $items->sum('subtotal');

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $this->shipping($subtotal),
            'user' => $request->user(),
        ]);
    }

    // Grava o pedido
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'zipcode' => ['required', 'regex:/^\d{5}-?\d{3}$/'],
            'street' => ['required', 'string', 'max:150'],
            'number' => ['required', 'string', 'max:10'],
            'complement' => ['nullable', 'string', 'max:60'],
            'district' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'size:2'],
        ], [
            'required' => 'Preencha este campo.',
            'zipcode.regex' => 'CEP inválido: use 00000-000.',
            'state.size' => 'Use a sigla: SP, RJ, MG...',
        ]);

        $cart = $this->cart->raw();

        if (empty($cart)) {
            return redirect()->route('carrinho.index');
        }

        // Tudo ou nada: se algo falhar no meio, o banco desfaz o pedido inteiro
        $order = DB::transaction(function () use ($request, $data, $cart) {
            // lockForUpdate: trava as linhas dos produtos até o fim da transação (ninguém vende o mesmo estoque)
            $products = Product::whereIn('id', array_keys($cart))
                ->where('active', true)
                ->lockForUpdate()
                ->get();

            $subtotal = 0;
            $lines = [];

            foreach ($products as $product) {
                $quantity = $cart[$product->id];

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Só temos {$product->stock} unidade(s) de {$product->name}. Ajuste o carrinho.",
                    ]);
                }

                $lineTotal = $product->price * $quantity;
                $subtotal += $lineTotal;

                // Nome e preço copiados: se o produto mudar amanhã, o pedido continua igual
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineTotal,
                ];

                $product->decrement('stock', $quantity);
            }

            $shipping = $this->shipping($subtotal);

            $order = $request->user()->orders()->create($data + [
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('pedidos.show', $order)
            ->with('sucesso', 'Pedido recebido! Número ' . $order->id . '.');
    }

    // A página do pedido: só o dono pode ver
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('orders.show', [
            'order' => $order->load('items'),
        ]);
    }

    private function shipping(float $subtotal): float
    {
        return $subtotal >= self::FREE_SHIPPING_FROM ? 0 : self::SHIPPING;
    }
}
