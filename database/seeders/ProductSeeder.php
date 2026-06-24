<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Productos demo para mostrar el marketplace con datos reales en base de datos.
     */
    public function run(): void
    {
        $seller = User::updateOrCreate(
            ['email' => 'vendedor.demo@marketplacepro.test'],
            [
                'name' => 'Vendedor Demo',
                'password' => Hash::make('12345678'),
                'role' => 'vendedor',
                'city' => 'Santa Cruz',
                'store_name' => 'Demo Store',
                'main_category' => 'Tecnología',
                'phone' => '70000000',
                'store_description' => 'Tienda de demostración para productos del marketplace.',
                'plan' => 'pro',
            ]
        );

        $products = [
            [
                'category' => 'Tecnología',
                'name' => 'Audífonos inalámbricos',
                'description' => 'Audífonos Bluetooth con estuche de carga, ideales para música, clases y trabajo.',
                'price' => 120.00,
                'stock' => 8,
                'image' => 'product-headphones.jpg',
            ],
            [
                'category' => 'Tecnología',
                'name' => 'Smartwatch deportivo',
                'description' => 'Reloj inteligente con control de actividad, notificaciones y diseño moderno.',
                'price' => 180.00,
                'stock' => 5,
                'image' => 'product-smartwatch.jpg',
            ],
            [
                'category' => 'Moda',
                'name' => 'Zapatillas urbanas',
                'description' => 'Zapatillas cómodas para uso diario con estilo casual y moderno.',
                'price' => 250.00,
                'stock' => 4,
                'image' => 'product-sneakers.jpg',
            ],
            [
                'category' => 'Moda',
                'name' => 'Chaqueta casual',
                'description' => 'Chaqueta ligera para uso diario, combinable con diferentes estilos.',
                'price' => 210.00,
                'stock' => 3,
                'image' => 'product-jacket.jpg',
            ],
            [
                'category' => 'Accesorios',
                'name' => 'Mochila urbana',
                'description' => 'Mochila resistente con compartimentos para laptop, libros y accesorios.',
                'price' => 160.00,
                'stock' => 6,
                'image' => 'product-backpack.jpg',
            ],
            [
                'category' => 'Hogar',
                'name' => 'Lámpara de escritorio',
                'description' => 'Lámpara moderna para escritorio, ideal para estudio o trabajo desde casa.',
                'price' => 95.00,
                'stock' => 10,
                'image' => 'product-lamp.jpg',
            ],
            [
                'category' => 'Libros',
                'name' => 'Libro de programación',
                'description' => 'Material de apoyo para aprender fundamentos de programación y desarrollo web.',
                'price' => 70.00,
                'stock' => 7,
                'image' => 'product-book.jpg',
            ],
            [
                'category' => 'Tecnología',
                'name' => 'Teclado mecánico compacto',
                'description' => 'Teclado compacto con teclas mecánicas, ideal para trabajo, estudio y gaming.',
                'price' => 220.00,
                'stock' => 4,
                'image' => 'product-keyboard.jpg',
            ],
            [
                'category' => 'Hogar',
                'name' => 'Silla moderna',
                'description' => 'Silla cómoda para escritorio, sala o espacio de trabajo personal.',
                'price' => 300.00,
                'stock' => 2,
                'image' => 'product-chair.jpg',
            ],
            [
                'category' => 'Deportes',
                'name' => 'Botella deportiva',
                'description' => 'Botella reutilizable para entrenamiento, caminatas o uso diario.',
                'price' => 45.00,
                'stock' => 12,
                'image' => 'product-bottle.jpg',
            ],
            [
                'category' => 'Tecnología',
                'name' => 'Cámara compacta',
                'description' => 'Cámara pequeña para fotografías casuales, viajes o creación de contenido.',
                'price' => 420.00,
                'stock' => 2,
                'image' => 'product-camera.jpg',
            ],
            [
                'category' => 'Accesorios',
                'name' => 'Poster decorativo',
                'description' => 'Poster decorativo para habitación, estudio o espacio personal.',
                'price' => 50.00,
                'stock' => 9,
                'image' => 'product-poster.jpg',
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])->first();

            if (!$category) {
                continue;
            }

            $slug = Str::slug($item['name']);

            Product::updateOrCreate(
                [
                    'user_id' => $seller->id,
                    'slug' => $slug,
                ],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $item['image'],
                    'status' => $item['stock'] > 0 ? 'activo' : 'agotado',
                    'is_featured' => true,
                ]
            );
        }
    }
}