<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil product dan ingredient berdasarkan nama
        $espressoId = DB::table('products')->where('name', 'Espresso')->value('id');
        $latteId = DB::table('products')->where('name', 'Latte')->value('id');
        $hotChocoId = DB::table('products')->where('name', 'Hot Chocolate')->value('id');

        $coffeeBeansId = DB::table('ingredients')->where('name', 'Coffee Beans')->value('id');
        $milkId = DB::table('ingredients')->where('name', 'Milk')->value('id');
        $chocoId = DB::table('ingredients')->where('name', 'Chocolate Syrup')->value('id');
        $waterId = DB::table('ingredients')->where('name', 'Water')->value('id');

        $recipes = [];

        if ($espressoId && $coffeeBeansId) {
            $recipes[] = ['product_id' => $espressoId, 'ingredient_id' => $coffeeBeansId, 'quantity' => 18.00, 'created_at' => $now, 'updated_at' => $now];
            if ($waterId) {
                $recipes[] = ['product_id' => $espressoId, 'ingredient_id' => $waterId, 'quantity' => 30.00, 'created_at' => $now, 'updated_at' => $now];
            }
        }

        if ($latteId && $coffeeBeansId && $milkId) {
            $recipes[] = ['product_id' => $latteId, 'ingredient_id' => $coffeeBeansId, 'quantity' => 18.00, 'created_at' => $now, 'updated_at' => $now];
            $recipes[] = ['product_id' => $latteId, 'ingredient_id' => $milkId, 'quantity' => 200.00, 'created_at' => $now, 'updated_at' => $now];
        }

        if ($hotChocoId && $chocoId && $milkId) {
            $recipes[] = ['product_id' => $hotChocoId, 'ingredient_id' => $chocoId, 'quantity' => 40.00, 'created_at' => $now, 'updated_at' => $now];
            $recipes[] = ['product_id' => $hotChocoId, 'ingredient_id' => $milkId, 'quantity' => 200.00, 'created_at' => $now, 'updated_at' => $now];
        }

        if (!empty($recipes)) {
            DB::table('recipes')->insert($recipes);
        }
    }
}
