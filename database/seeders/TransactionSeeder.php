<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Contoh membuat satu transaksi (details akan dibuat oleh TransactionDetailSeeder)
        $invoice = 'INV-' . date('Ymd') . '-0001';

        // Jika sudah ada invoice yang sama, tambahkan suffix
        $exists = DB::table('transactions')->where('invoice_number', $invoice)->exists();
        if ($exists) {
            $invoice .= '-1';
        }

        // Total dan pembayaran akan diupdate/diatur konsisten dengan detail yang dibuat nanti.
        // Untuk seed sederhana, buat total 0 dulu; TransactionDetailSeeder akan membuat detail dan dapat memperbarui jika diinginkan.
        DB::table('transactions')->insert([
            'invoice_number' => $invoice,
            'total_amount' => 0,
            'paid_amount' => 0,
            'change_amount' => 0,
            'transaction_date' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
