<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

// O carrinho fica na sessão (que está no Redis): ['id do produto' => quantidade]
class Cart
{
    private const KEY = 'cart';

    // O que está guardado na sessão, do jeito que está
    public function raw(): array
    {
        return session(self::KEY, []);
    }

    // Soma ao que já tinha, sem passar do estoque
    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->raw();
        $current = $items[$product->id] ?? 0;

        $items[$product->id] = min($current + $quantity, $product->stock);

        session([self::KEY => $items]);
    }

    // Troca a quantidade; zero tira do carrinho
    public function update(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($product);
            return;
        }

        $items = $this->raw();
        $items[$product->id] = min($quantity, $product->stock);

        session([self::KEY => $items]);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);

        session([self::KEY => $items]);
    }

    // Esvazia o carrinho (depois que o pedido é gravado)
    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    // Total de unidades: é o número do contador no topo
    public function count(): int
    {
        return array_sum($this->raw());
    }

    // Os produtos vêm do banco: o preço NUNCA sai da sessão nem do formulário
    public function items(): Collection
    {
        $items = $this->raw();

        return Product::with(['images', 'category'])
            ->whereIn('id', array_keys($items))
            ->where('active', true)
            ->get()
            ->map(function (Product $product) use ($items) {
                $product->quantity = $items[$product->id];
                $product->subtotal = $product->price * $product->quantity;

                return $product;
            });
    }
}
