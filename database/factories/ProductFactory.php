<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        $purchasePrice = fake()->randomFloat(2, 10, 500);
        return [
            'category_id' => Category::factory(),
            'name' => fake()->name,
            'image' => fake()->randomElement(['products/1.jpg','products/2.jpg','products/3.jpg','products/4.jpg','products/5.jpg']),
            'purchase_price' => $purchasePrice,
            'sale_price' => fake()->randomFloat(2, $purchasePrice, $purchasePrice * 1.4), // 0% to 40% markup
            'stock' => fake()->numberBetween(0, 200),
        ];
    }
}
