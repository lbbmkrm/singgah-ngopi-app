<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil transaksi terbaru yang dibuat oleh TransactionSeeder
        $transaction = DB::table('transactions')->orderBy('id', 'desc')->first();
        if (!$transaction) {
            return;
        }

        // Contoh memilih beberapa produk untuk detail
        $espresso = DB::table('products')->where('name', 'Espresso')->first();
        $latte = DB::table('products')->where('name', 'Latte')->first();

        $details = [];
        $total = 0;

        if ($espresso) {
            $qty = 1;
            $subtotal = $espresso->price * $qty;
            $details[] = [
                'transaction_id' => $transaction->id,
                'product_id' => $espresso->id,
                'product_name' => $espresso->name,
                'price' => $espresso->price,
                'quantity' => $qty,
                'subtotal' => $subtotal,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $total += $subtotal;
        }

        if ($latte) {
            $qty = 2;
            $subtotal = $latte->price * $qty;
            $details[] = [
                'transaction_id' => $transaction->id,
                'product_id' => $latte->id,
                'product_name' => $latte->name,
                'price' => $latte->price,
                'quantity' => $qty,
                'subtotal' => $subtotal,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $total += $subtotal;
        }

        if (!empty($details)) {
            DB::table('transaction_details')->insert($details);

            // Update transaction totals
            $paid = $total; // assume exact paid for seed
            $change = 0;

            DB::table('transactions')->where('id', $transaction->id)->update([
                'total_amount' => $total,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'updated_at' => $now,
            ]);
        }
    }
}
