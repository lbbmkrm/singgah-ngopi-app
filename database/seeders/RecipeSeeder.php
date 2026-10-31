<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Helper untuk mengambil id berdasarkan nama
        $product = fn (string $name) => DB::table('products')
            ->where('name', $name)
            ->value('id');

        $ingredient = fn (string $name) => DB::table('ingredients')
            ->where('name', $name)
            ->value('id');

        // Daftar resep
        $recipeData = [

            // ==========================
            // Coffee
            // ==========================

            'Espresso' => [
                ['Biji Kopi', 18],
                ['Air Mineral', 30],
            ],

            'Americano' => [
                ['Biji Kopi', 18],
                ['Air Mineral', 150],
            ],

            'Cappuccino' => [
                ['Biji Kopi', 18],
                ['Susu Fresh Milk', 150],
            ],

            'Cafe Latte' => [
                ['Biji Kopi', 18],
                ['Susu Fresh Milk', 180],
            ],

            'Kopi Susu Gula Aren' => [
                ['Biji Kopi', 18],
                ['Susu Fresh Milk', 150],
                ['Gula Aren', 20],
            ],

            'Kopi Tubruk' => [
                ['Biji Kopi', 15],
                ['Air Mineral', 180],
            ],

            'Sanger' => [
                ['Biji Kopi', 18],
                ['Susu Fresh Milk', 120],
                ['Gula Pasir', 10],
            ],

            'V60' => [
                ['Biji Kopi', 20],
                ['Air Mineral', 300],
            ],

            // ==========================
            // Non Coffee
            // ==========================

            'Green Tea' => [
                ['Green Tea Powder', 15],
                ['Susu Fresh Milk', 180],
            ],

            'Matcha' => [
                ['Matcha Powder', 15],
                ['Susu Fresh Milk', 180],
            ],

            'Milk Tea' => [
                ['Teh Hitam', 10],
                ['Susu Fresh Milk', 180],
                ['Gula Pasir', 10],
            ],

            'Susu' => [
                ['Susu Fresh Milk', 200],
            ],

            // ==========================
            // Snack
            // ==========================

            'Kentang Goreng' => [
                ['Kentang Beku', 150],
            ],

            'Nugget' => [
                ['Nugget Ayam', 6],
            ],

            'Roti' => [
                ['Roti Tawar', 2],
            ],

            'Roti Bakar' => [
                ['Roti Tawar', 2],
            ],

            'Pisang Goreng' => [
                ['Pisang', 2],
            ],
        ];

        $recipes = [];

        foreach ($recipeData as $productName => $ingredients) {

            $productId = $product($productName);

            if (! $productId) {
                continue;
            }

            foreach ($ingredients as [$ingredientName, $quantity]) {

                $ingredientId = $ingredient($ingredientName);

                if (! $ingredientId) {
                    continue;
                }

                $recipes[] = [
                    'product_id' => $productId,
                    'ingredient_id' => $ingredientId,
                    'quantity' => $quantity,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($recipes)) {
            DB::table('recipes')->insert($recipes);
        }
    }
}
