<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Uma categoria de teste: "Categoria 4821", slug "categoria-4821".
     */
    public function definition(): array
    {
        $name = 'Categoria ' . fake()->unique()->numberBetween(1000, 9999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
