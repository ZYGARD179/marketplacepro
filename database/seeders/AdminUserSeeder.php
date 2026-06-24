<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea un usuario administrador para pruebas y defensa.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@marketplacepro.test'],
            [
                'name' => 'Administrador MarketPlacePro',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'city' => 'Santa Cruz',
                'store_name' => 'Administración MarketPlacePro',
                'main_category' => 'General',
                'phone' => '70000001',
                'store_description' => 'Cuenta administrativa del sistema.',
                'plan' => 'enterprise',
            ]
        );
    }
}