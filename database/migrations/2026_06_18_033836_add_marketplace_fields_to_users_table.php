<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega campos necesarios para diferenciar compradores, vendedores y administradores.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('comprador');
            $table->string('city')->nullable();

            // Datos usados principalmente cuando el usuario es vendedor
            $table->string('store_name')->nullable();
            $table->string('main_category')->nullable();
            $table->string('phone')->nullable();
            $table->text('store_description')->nullable();

            // Plan elegido desde la landing: freemium, pro o enterprise
            $table->string('plan')->default('freemium');
        });
    }

    /**
     * Revierte los campos agregados si se hace rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'city',
                'store_name',
                'main_category',
                'phone',
                'store_description',
                'plan',
            ]);
        });
    }
};