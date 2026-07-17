<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IngredientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'unit' => $this->faker->randomElement(['gram', 'kg', 'ml', 'liter', 'pcs']),
            'stock' => $this->faker->numberBetween(100, 10000),
            'min_stock' => $this->faker->numberBetween(50, 5000),
        ];
    }
}
