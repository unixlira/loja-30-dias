<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    // Peças para montar nomes que parecem de loja de verdade
    private const ITEMS = [
        'Cafeteira', 'Liquidificador', 'Panela', 'Frigideira', 'Chaleira',
        'Luminária', 'Furadeira', 'Parafusadeira', 'Jogo de Chaves', 'Trena',
        'Garrafa Térmica', 'Pote Hermético', 'Organizador', 'Escada', 'Ventilador',
        'Mangueira', 'Lanterna', 'Caixa de Ferramentas', 'Aspirador', 'Varal',
    ];

    private const MODELS = ['Premium', 'Inox', 'Slim', 'Plus', 'Max', 'Essencial', 'Gourmet', 'Smart', 'Pro', 'Compacta'];

    private const PHRASES = [
        'Feito para durar e fácil de limpar.',
        'Ótimo para o dia a dia da sua casa.',
        'Acabamento caprichado e tamanho na medida certa.',
        'Leve, resistente e bonito em qualquer ambiente.',
        'Garantia de 12 meses direto com o fabricante.',
        'Um presente que todo mundo usa.',
    ];

    /**
     * Um produto de teste. Cada vez que roda, sai um diferente.
     */
    public function definition(): array
    {
        $name = fake()->randomElement(self::ITEMS) . ' '
            . fake()->randomElement(self::MODELS) . ' '
            . fake()->unique()->numberBetween(100, 999);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => implode(' ', fake()->randomElements(self::PHRASES, 2)),
            'price' => fake()->randomFloat(2, 19.90, 899.90),
            'stock' => fake()->numberBetween(0, 50),
            'active' => true,
        ];
    }

    // Estado: produto desligado, fora da vitrine
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}
