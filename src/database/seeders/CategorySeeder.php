<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * As categorias da loja: fixas, escritas na mão.
     */
    public function run(): void
    {
        $names = ['Cozinha', 'Casa', 'Ferramentas', 'Jardim', 'Iluminação', 'Organização'];

        foreach ($names as $name) {
            // Procura pelo slug: se já existe, não duplica
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }
    }
}
