<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('categories')->insert([
            ['name' => 'Coffee', 'description' => 'Minuman berbasis kopi', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Non-Coffee', 'description' => 'Minuman non-kopi seperti teh dan cokelat', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Snack', 'description' => 'Makanan ringan dan kue', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
