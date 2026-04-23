<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'price' => fake()->randomFloat(2, 10, 3000),
            'category_id' => Category::factory(),
            'in_stock' => fake()->boolean(80),
            'rating' => fake()->randomFloat(1, 0, 5),
        ];
    }
}
