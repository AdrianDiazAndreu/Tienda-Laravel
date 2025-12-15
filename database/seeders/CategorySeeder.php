<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrónica', 'slug' => 'electronica'],
            ['name' => 'Moda', 'slug' => 'moda'],
            ['name' => 'Hogar', 'slug' => 'hogar'],
            ['name' => 'Deportes', 'slug' => 'deportes'],
            ['name' => 'Juguetes', 'slug' => 'juguetes'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
