<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Órdenes generadas al confirmar una compra simulada.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Comprador que realiza la orden
            $table->foreignId('buyer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('order_number')->unique();

            // Monto total de productos comprados
            $table->decimal('subtotal', 10, 2)->default(0);

            // Comisión total de la plataforma, por ejemplo 5%
            $table->decimal('commission_total', 10, 2)->default(0);

            // Total pagado por el comprador en la compra simulada
            $table->decimal('total', 10, 2)->default(0);

            // La compra será simulada, por eso puede completarse inmediatamente
            $table->enum('status', ['pendiente', 'completada', 'cancelada'])
                ->default('completada');
$table->string('payment_method')->default('registro_interno');
            

            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla de órdenes.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};