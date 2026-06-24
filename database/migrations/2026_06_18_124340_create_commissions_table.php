<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Comisiones generadas por cada venta.
     */
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('order_item_id')
                ->constrained('order_items')
                ->cascadeOnDelete();

            $table->foreignId('seller_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // Porcentaje de comisión de la plataforma
            $table->decimal('percentage', 5, 2)->default(5.00);

            // Monto calculado de comisión
            $table->decimal('amount', 10, 2);

            $table->enum('status', ['pendiente', 'registrada', 'anulada'])
                ->default('registrada');

            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla de comisiones.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};