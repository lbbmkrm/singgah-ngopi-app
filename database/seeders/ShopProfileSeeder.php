<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ShopProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('shop_profiles')->insert([
            'shop_name' => 'POS Coffee',
            'description' => 'Kedai kopi kecil yang ramah dan nyaman',
            'address' => 'Jalan Contoh No.1, Kota',
            'phone' => '081234567890',
            'instagram' => '@poscoffee',
            'tiktok' => '@poscoffee',
            'whatsapp' => '081234567890',
            'opening_hours' => '08:00-20:00',
            'logo' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
