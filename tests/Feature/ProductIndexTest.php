<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_filters_products_by_query_parameters(): void
    {
        $phones = Category::factory()->create(['name' => 'Phones', 'slug' => 'phones']);
        $laptops = Category::factory()->create(['name' => 'Laptops', 'slug' => 'laptops']);

        Product::factory()->create([
            'name' => 'Apple iPhone 15',
            'price' => 900,
            'category_id' => $phones->id,
            'in_stock' => true,
            'rating' => 4.8,
        ]);

        Product::factory()->create([
            'name' => 'Apple MacBook Air',
            'price' => 1200,
            'category_id' => $laptops->id,
            'in_stock' => true,
            'rating' => 4.9,
        ]);

        Product::factory()->create([
            'name' => 'Samsung Galaxy',
            'price' => 700,
            'category_id' => $phones->id,
            'in_stock' => false,
            'rating' => 4.6,
        ]);

        $this->getJson('/api/products?q=iphone&price_from=800&price_to=1000&category_id='.$phones->id.'&in_stock=true&rating_from=4.5')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Apple iPhone 15');
    }

    public function test_it_sorts_products_by_price_desc(): void
    {
        Product::factory()->create(['name' => 'Budget Phone', 'price' => 300]);
        Product::factory()->create(['name' => 'Premium Phone', 'price' => 1300]);

        $this->getJson('/api/products?sort=price_desc')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Premium Phone');
    }

    public function test_it_validates_filter_values(): void
    {
        $this->getJson('/api/products?sort=wrong&rating_from=6&per_page=101')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sort', 'rating_from', 'per_page']);
    }
}
