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
        'shop_name'     => 'Singgah Ngopi',
        'description'   => 'Kedai kopi rumahan dengan cita rasa autentik, diseduh dengan sepenuh hati untuk setiap momenmu.',
        'address'       => 'Desa Sei Mencirim, Kecamatan Sunggal, Kabupaten Deli Serdang, Sumatera Utara',
        'phone'         => 6281260658759,
        'instagram'     => '@singgahngopi',
        'tiktok'        => '@singgahngopi',
        'whatsapp'      => 6281260658759,
        'opening_hours' => '08:00-20:00',
        'logo'          => null,
        'created_at'    => $now,
        'updated_at'    => $now,
    ]);
}
}
