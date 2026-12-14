<?php

namespace Database\Seeders;

use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class ProductImageSeeder extends Seeder
{
    // Fotos de exemplo: database/seeders/fotos/{slug do produto}/1.jpg, 2.jpg...
    public function run(): void
    {
        // Rodou de novo? Começa do zero, sem foto repetida
        ProductImage::query()->delete();

        foreach (glob(database_path('seeders/fotos/*'), GLOB_ONLYDIR) as $folder) {
            foreach (glob("$folder/*.jpg") as $file) {
                Artisan::call('loja:foto', ['product' => basename($folder), 'file' => $file]);
            }
        }
    }
}
