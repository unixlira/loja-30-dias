<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Os 4 produtos da loja, sempre com o mesmo endereço, e depois os de teste.
     */
    public function run(): void
    {
        $kitchen = Category::where('slug', 'cozinha')->firstOrFail();
        $home = Category::where('slug', 'casa')->firstOrFail();

        $kitchen->products()->updateOrCreate(
            ['slug' => 'cafeteira-eletrica'],
            ['name' => 'Cafeteira Elétrica', 'price' => 189.90, 'stock' => 10, 'description' => 'Faz até 30 xícaras e mantém o café quente por 2 horas.'],
        );
        $kitchen->products()->updateOrCreate(
            ['slug' => 'jogo-de-panelas'],
            ['name' => 'Jogo de Panelas Antiaderente', 'price' => 349.00, 'stock' => 5, 'description' => 'Cinco peças com tampa de vidro, para todo tipo de fogão.'],
        );
        $kitchen->products()->updateOrCreate(
            ['slug' => 'garrafa-termica'],
            ['name' => 'Garrafa Térmica 1 Litro', 'price' => 64.50, 'stock' => 20, 'description' => 'Café quente por 12 horas, água gelada por 24.'],
        );
        $home->products()->updateOrCreate(
            ['slug' => 'luminaria-de-mesa'],
            ['name' => 'Luminária de Mesa LED', 'price' => 79.90, 'stock' => 8, 'description' => 'Três tons de luz e braço que dobra para qualquer lado.'],
        );

        // Em cada categoria: 8 produtos de teste na vitrine e 1 desligado
        foreach (Category::all() as $category) {
            Product::factory(8)->for($category)->create();
            Product::factory()->inactive()->for($category)->create();
        }
    }
}
