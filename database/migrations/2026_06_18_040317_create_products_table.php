<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla principal de productos publicados por vendedores.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Vendedor propietario del producto
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Categoría del producto
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);

            $table->string('image')->nullable();

            // activo: visible en catálogo
            // inactivo: oculto temporalmente
            // agotado: sin stock disponible
            $table->enum('status', ['activo', 'inactivo', 'agotado'])
                ->default('activo');

            $table->boolean('is_featured')->default(false);

            $table->timestamps();

            $table->unique(['user_id', 'slug']);
        });
    }

    /**
     * Elimina la tabla de productos.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};