<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = DB::table('products')->get();

        if ($products->isEmpty()) {
            return;
        }

        $invoiceCounter = 1;

        // Periode 1 - 31 Juli 2026
        $startDate = Carbon::create(2026, 7, 1);
        $endDate = Carbon::create(2026, 7, 31);

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {

            // Weekend lebih ramai
            $transactionCount = $date->isWeekend()
                ? rand(15, 25)
                : rand(8, 15);

            for ($i = 0; $i < $transactionCount; $i++) {

                $transactionTime = $date->copy()->setTime(
                    rand(8, 21),
                    rand(0, 59),
                    rand(0, 59)
                );

                $invoice = sprintf(
                    'INV-%s-%04d',
                    $date->format('Ymd'),
                    $invoiceCounter++
                );

                $transactionId = DB::table('transactions')->insertGetId([
                    'invoice_number' => $invoice,
                    'total_amount' => 0,
                    'paid_amount' => 0,
                    'change_amount' => 0,
                    'transaction_date' => $transactionTime,
                    'created_at' => $transactionTime,
                    'updated_at' => $transactionTime,
                ]);

                // 1 - 4 item berbeda dalam satu transaksi
                $selectedProducts = $products
                    ->shuffle()
                    ->take(rand(1, 4));

                $total = 0;

                foreach ($selectedProducts as $product) {

                    $qty = rand(1, 3);
                    $subtotal = $product->price * $qty;

                    DB::table('transaction_details')->insert([
                        'transaction_id' => $transactionId,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                        'created_at' => $transactionTime,
                        'updated_at' => $transactionTime,
                    ]);

                    $total += $subtotal;
                }

                // Pembayaran dibulatkan ke atas kelipatan Rp5.000
                $paid = ceil($total / 5000) * 5000;
                $change = $paid - $total;

                DB::table('transactions')
                    ->where('id', $transactionId)
                    ->update([
                        'total_amount' => $total,
                        'paid_amount' => $paid,
                        'change_amount' => $change,
                        'updated_at' => $transactionTime,
                    ]);
            }
        }
    }
}
