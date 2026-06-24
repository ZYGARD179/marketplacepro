<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Categorías iniciales del marketplace.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tecnología',
                'image' => 'category-technology.jpg',
                'description' => 'Celulares, audífonos, gadgets y accesorios digitales.',
            ],
            [
                'name' => 'Moda',
                'image' => 'category-fashion.jpg',
                'description' => 'Ropa, calzado, prendas urbanas y accesorios personales.',
            ],
            [
                'name' => 'Hogar',
                'image' => 'category-home.jpg',
                'description' => 'Decoración, muebles, utensilios y artículos para el hogar.',
            ],
            [
                'name' => 'Deportes',
                'image' => 'category-sports.jpg',
                'description' => 'Ropa deportiva, equipamiento y accesorios de entrenamiento.',
            ],
            [
                'name' => 'Libros',
                'image' => 'category-books.jpg',
                'description' => 'Libros, apuntes, material académico y lectura general.',
            ],
            [
                'name' => 'Accesorios',
                'image' => 'category-accessories.jpg',
                'description' => 'Complementos, detalles, artículos personales y accesorios variados.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'image' => $category['image'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}