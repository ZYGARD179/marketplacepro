<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Carrito temporal de cada comprador.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // Usuario comprador dueño del carrito
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Producto agregado al carrito
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->timestamps();

            // Un mismo usuario no debe repetir el mismo producto en varias filas
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Elimina la tabla de carrito.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};