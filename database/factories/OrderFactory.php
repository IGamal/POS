<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'total_price' => 0,
            'created_at' => fake()->dateTimeBetween('-5 year', 'now'),
            'updated_at' => now(),
        ];
    }

        /**
         * Configure the model factory to attach pivot records.
         */
        public function configure(): static
    {
        return $this->afterCreating(function (Order $order) {
            $products = Product::inRandomOrder()->take(fake()->numberBetween(1, 5))->get();

            if ($products->isEmpty()) {
                $products = Product::factory()->count(2)->create();
            }

            $calculatedTotal = 0;

            foreach ($products as $product) {
                $quantity = fake()->numberBetween(1, 5);

                $order->products()->attach($product->id, [
                    'quantity' => $quantity,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->created_at,
                ]);

                $calculatedTotal += $product->sale_price * $quantity;
            }

            $order->update([
                'total_price' => $calculatedTotal,
            ]);
        });
    }
}
