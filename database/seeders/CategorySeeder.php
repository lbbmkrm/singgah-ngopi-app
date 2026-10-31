<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('categories')->insert([
            [
                'name' => 'Coffee',
                'description' => 'Minuman berbasis kopi seperti espresso, latte, americano, dan manual brew.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Non-Coffee',
                'description' => 'Minuman tanpa kopi seperti matcha, green tea, milk tea, dan susu.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Snack',
                'description' => 'Makanan ringan pendamping kopi seperti roti bakar, kentang goreng, nugget, dan pisang goreng.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
