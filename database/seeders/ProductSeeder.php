<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $coffeeCategoryId    = DB::table('categories')->where('name', 'Coffee')->value('id');
        $nonCoffeeCategoryId = DB::table('categories')->where('name', 'Non-Coffee')->value('id');
        $snackCategoryId     = DB::table('categories')->where('name', 'Snack')->value('id');

        $products = [
            /*
            |--------------------------------------------------------------------------
            | Coffee
            |--------------------------------------------------------------------------
            */
            ['category_id' => $coffeeCategoryId, 'name' => 'Espresso',             'description' => 'Single shot espresso.',                 'price' => 15000, 'image_file' => 'espresso.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Americano',            'description' => 'Espresso dengan tambahan air panas.',    'price' => 18000, 'image_file' => 'americano.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Cappuccino',           'description' => 'Espresso dengan steamed milk dan foam.', 'price' => 23000, 'image_file' => 'cappuccino.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Cafe Latte',           'description' => 'Espresso dengan susu segar.',            'price' => 23000, 'image_file' => 'cafe-latte.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Kopi Susu Gula Aren', 'description' => 'Espresso, susu, dan gula aren.',         'price' => 22000, 'image_file' => 'kopi-susu-gula-aren.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Kopi Tubruk',         'description' => 'Kopi hitam tradisional.',                'price' => 12000, 'image_file' => 'kopi-tubruk.png'],
            ['category_id' => $coffeeCategoryId, 'name' => 'Sanger',              'description' => 'Kopi khas Aceh dengan susu.',            'price' => 18000, 'image_file' => null],
            ['category_id' => $coffeeCategoryId, 'name' => 'V60',                 'description' => 'Manual brew metode V60.',                'price' => 25000, 'image_file' => null],

            /*
            |--------------------------------------------------------------------------
            | Non Coffee
            |--------------------------------------------------------------------------
            */
            ['category_id' => $nonCoffeeCategoryId, 'name' => 'Green Tea', 'description' => 'Minuman green tea.', 'price' => 18000, 'image_file' => 'green-tea.png'],
            ['category_id' => $nonCoffeeCategoryId, 'name' => 'Susu',      'description' => 'Susu segar.',        'price' => 15000, 'image_file' => null],
            ['category_id' => $nonCoffeeCategoryId, 'name' => 'Milk Tea',  'description' => 'Teh susu manis.',    'price' => 18000, 'image_file' => null],
            ['category_id' => $nonCoffeeCategoryId, 'name' => 'Matcha',    'description' => 'Matcha latte.',      'price' => 22000, 'image_file' => null],

            /*
            |--------------------------------------------------------------------------
            | Snack
            |--------------------------------------------------------------------------
            */
            ['category_id' => $snackCategoryId, 'name' => 'Kentang Goreng', 'description' => 'Kentang goreng renyah.',             'price' => 18000, 'image_file' => 'kentang-goreng.png'],
            ['category_id' => $snackCategoryId, 'name' => 'Nugget',         'description' => 'Nugget ayam goreng.',                'price' => 18000, 'image_file' => null],
            ['category_id' => $snackCategoryId, 'name' => 'Roti',           'description' => 'Roti tawar dengan selai.',           'price' => 12000, 'image_file' => null],
            ['category_id' => $snackCategoryId, 'name' => 'Roti Bakar',     'description' => 'Roti bakar dengan topping pilihan.', 'price' => 18000, 'image_file' => null],
            ['category_id' => $snackCategoryId, 'name' => 'Pisang Goreng',  'description' => 'Pisang goreng hangat.',              'price' => 15000, 'image_file' => null],
        ];

        $rows = [];

        foreach ($products as $product) {
            $imagePath = null;

            if ($product['image_file'] !== null) {
                $sourcePath  = database_path('seeders/assets/products/' . $product['image_file']);
                $storagePath = 'products/' . $product['image_file'];

                if (file_exists($sourcePath)) {
                    Storage::disk('public')->put(
                        $storagePath,
                        file_get_contents($sourcePath)
                    );
                    $imagePath = $storagePath;
                }
            }

            $rows[] = [
                'category_id' => $product['category_id'],
                'name'        => $product['name'],
                'description' => $product['description'],
                'price'       => $product['price'],
                'image'       => $imagePath,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        DB::table('products')->insert($rows);
    }
}