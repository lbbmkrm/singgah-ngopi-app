<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransactionDetail>
 */
class TransactionDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->numberBetween(10000, 30000);
        $qty = fake()->numberBetween(1, 5);

        return [
            'transaction_id' => Transaction::factory(),
            'product_id'     => Product::factory(),
            'product_name'   => fake()->word(),
            'price'          => $price,
            'quantity'       => $qty,
            'subtotal'       => $price * $qty,
        ];
    }
}
