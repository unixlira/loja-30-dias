<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // O pedido: quem comprou, para onde vai e quanto deu
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Cliente com pedido não pode ser apagado
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('status', 30)->default('aguardando_pagamento');

            // Entrega
            $table->string('name', 100);
            $table->string('phone', 20);
            $table->string('zipcode', 9);
            $table->string('street', 150);
            $table->string('number', 10);
            $table->string('complement', 60)->nullable();
            $table->string('district', 80);
            $table->string('city', 80);
            $table->char('state', 2);

            // Valores
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
