<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AddProductPhoto extends Command
{
    // Uso: php artisan loja:foto jogo-de-panelas caminho/da/foto.jpg
    protected $signature = 'loja:foto {product : Slug do produto} {file : Caminho da imagem (jpg ou png)}';

    protected $description = 'Adiciona uma foto ao produto: corta quadrada, reduz para 800 x 800 e guarda no storage';

    public function handle(): int
    {
        $product = Product::where('slug', $this->argument('product'))->first();
        $file = $this->argument('file');

        if (! $product) {
            $this->error('Produto não encontrado.');

            return self::FAILURE;
        }

        // getimagesize devolve false se o arquivo não for uma imagem de verdade
        $info = is_file($file) ? getimagesize($file) : false;

        if (! $info || ! in_array($info['mime'], ['image/jpeg', 'image/png'])) {
            $this->error('Envie uma imagem JPG ou PNG.');

            return self::FAILURE;
        }

        // GD: abre a imagem original
        $original = imagecreatefromstring(file_get_contents($file));
        [$width, $height] = [$info[0], $info[1]];

        // Corta um quadrado do centro: o lado é a menor medida da imagem
        $side = min($width, $height);
        $x = intdiv($width - $side, 2);
        $y = intdiv($height - $side, 2);

        // Uma tela nova de 800 x 800 e a cópia reduzida do quadrado para dentro dela
        $photo = imagecreatetruecolor(800, 800);
        imagecopyresampled($photo, $original, 0, 0, $x, $y, 800, 800, $side, $side);

        // Gera o JPG na memória, com qualidade 82: leve e ainda nítido
        ob_start();
        imagejpeg($photo, null, 82);
        $jpg = ob_get_clean();

        // Nome único: o slug do produto + 8 letras sorteadas
        $path = 'produtos/' . $product->slug . '-' . Str::lower(Str::random(8)) . '.jpg';
        Storage::disk('public')->put($path, $jpg);

        // A foto nova vai para o fim da galeria
        $product->images()->create([
            'path' => $path,
            'position' => $product->images()->count(),
        ]);

        $this->info("Foto adicionada: $path (" . round(strlen($jpg) / 1024) . ' KB)');

        return self::SUCCESS;
    }
}
