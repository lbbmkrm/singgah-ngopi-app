<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('ingredients')->insert([
            ['name' => 'Coffee Beans', 'unit' => 'gram', 'stock' => 5000, 'min_stock' => 500, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Milk', 'unit' => 'ml', 'stock' => 20000, 'min_stock' => 2000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sugar', 'unit' => 'gram', 'stock' => 10000, 'min_stock' => 1000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Chocolate Syrup', 'unit' => 'ml', 'stock' => 5000, 'min_stock' => 500, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Water', 'unit' => 'ml', 'stock' => 50000, 'min_stock' => 5000, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
