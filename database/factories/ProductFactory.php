<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\CategoryFactory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->sentence(),
            'image_url' => 'https://picsum.photos/seed/' . $this->faker->uuid() . '/800/600',
            'ean' => $this->faker->unique()->ean13(),
            'price' => $this->faker->randomFloat(2, 5, 500),
            'discount' => $this->faker->boolean(30) ? $this->faker->numberBetween(5, 30) : 0,
            'stock' => $this->faker->numberBetween(0, 100),
            'free_shipping' => $this->faker->boolean(50),
        ];
    }
}
