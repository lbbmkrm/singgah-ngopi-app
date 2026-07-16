<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $coffeeCategoryId = DB::table('categories')->where('name', 'Coffee')->value('id');
        $nonCoffeeCategoryId = DB::table('categories')->where('name', 'Non-Coffee')->value('id');
        $snackCategoryId = DB::table('categories')->where('name', 'Snack')->value('id');

        DB::table('products')->insert([
            ['category_id' => $coffeeCategoryId, 'name' => 'Espresso', 'description' => 'Single shot espresso', 'price' => 12000.00, 'image' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $coffeeCategoryId, 'name' => 'Latte', 'description' => 'Espresso with steamed milk', 'price' => 20000.00, 'image' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $nonCoffeeCategoryId, 'name' => 'Hot Chocolate', 'description' => 'Cokelat panas lembut', 'price' => 18000.00, 'image' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $snackCategoryId, 'name' => 'Croissant', 'description' => 'Butter croissant', 'price' => 15000.00, 'image' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
