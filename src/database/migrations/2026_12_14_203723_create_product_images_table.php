<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // As fotos de cada produto: o arquivo fica no storage, aqui só o caminho
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            // Apagou o produto? As fotos dele saem junto
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            // A ordem na galeria: 0 é a foto principal
            $table->unsignedTinyInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
