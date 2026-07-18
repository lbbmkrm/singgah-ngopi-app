<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(10000, 200000);
        $paid = $total + fake()->numberBetween(0, 20000);

        return [
            'invoice_number'   => 'INV-' . fake()->unique()->numerify('########'),
            'total_amount'     => $total,
            'paid_amount'      => $paid,
            'change_amount'    => $paid - $total,
            'transaction_date' => now(),
        ];
    }
}
