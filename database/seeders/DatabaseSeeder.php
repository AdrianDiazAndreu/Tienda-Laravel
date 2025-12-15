<?php

namespace Database\Seeders;
// namespace App\Models;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $categories = collect([
            'Kits',
            'Bloques de agua',
            'Bombas de Agua',
            'Depositos',
            'Accesorios',
            'Montajes'
        ])->map(fn($name) => Category::create([
            'name' => $name,
            'slug' => \Str::slug($name),
        ]));


        // Crear productos enlazados a esas categorías
        $categories->each(function ($category) {
            Product::factory(100)->create([
                'category_id' => $category->id,
            ]);
        });
    }
}
