<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('ingredients')->insert([

            // Bahan Minuman
            [
                'name' => 'Biji Kopi',
                'unit' => 'gram',
                'stock' => 5000,
                'min_stock' => 500,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Susu Fresh Milk',
                'unit' => 'ml',
                'stock' => 20000,
                'min_stock' => 2000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Gula Aren',
                'unit' => 'ml',
                'stock' => 5000,
                'min_stock' => 500,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Gula Pasir',
                'unit' => 'gram',
                'stock' => 10000,
                'min_stock' => 1000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Matcha Powder',
                'unit' => 'gram',
                'stock' => 1000,
                'min_stock' => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Green Tea Powder',
                'unit' => 'gram',
                'stock' => 1000,
                'min_stock' => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Teh Hitam',
                'unit' => 'gram',
                'stock' => 1000,
                'min_stock' => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Air Mineral',
                'unit' => 'ml',
                'stock' => 50000,
                'min_stock' => 5000,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Bahan Snack
            [
                'name' => 'Kentang Beku',
                'unit' => 'gram',
                'stock' => 5000,
                'min_stock' => 500,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Nugget Ayam',
                'unit' => 'buah',
                'stock' => 200,
                'min_stock' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Roti Tawar',
                'unit' => 'lembar',
                'stock' => 100,
                'min_stock' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Pisang',
                'unit' => 'buah',
                'stock' => 100,
                'min_stock' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Minyak Goreng',
                'unit' => 'ml',
                'stock' => 10000,
                'min_stock' => 1000,
                'created_at' => $now,
                'updated_at' => $now,
            ],

        ]);
    }
}
