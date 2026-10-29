<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_transaction_history(): void
    {
        $this->get(route('history'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_transaction_history(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('history'))
            ->assertSuccessful();
    }

    public function test_history_lists_transactions_newest_first(): void
    {
        Transaction::factory()->create([
            'invoice_number' => 'INV-OLDER',
            'transaction_date' => now()->subDay(),
        ]);
        Transaction::factory()->create([
            'invoice_number' => 'INV-NEWER',
            'transaction_date' => now(),
        ]);

        Livewire::actingAs(User::factory()->create())
            ->test('pages::history')
            ->assertSeeInOrder(['INV-NEWER', 'INV-OLDER']);
    }

    public function test_history_filters_transactions_by_date_range(): void
    {
        Transaction::factory()->create([
            'invoice_number' => 'INV-IN-RANGE',
            'transaction_date' => now()->startOfDay(),
        ]);
        Transaction::factory()->create([
            'invoice_number' => 'INV-OUTSIDE-RANGE',
            'transaction_date' => now()->subDays(10),
        ]);

        Livewire::actingAs(User::factory()->create())
            ->test('pages::history')
            ->set('startDate', now()->toDateString())
            ->set('endDate', now()->toDateString())
            ->assertSee('INV-IN-RANGE')
            ->assertDontSee('INV-OUTSIDE-RANGE');
    }

    public function test_history_can_show_transaction_details(): void
    {
        $transaction = Transaction::factory()->create([
            'invoice_number' => 'INV-WITH-DETAIL',
            'total_amount' => 24000,
            'paid_amount' => 30000,
            'change_amount' => 6000,
        ]);

        TransactionDetail::factory()->create([
            'transaction_id' => $transaction->id,
            'product_name' => 'Kopi Susu',
            'price' => 12000,
            'quantity' => 2,
            'subtotal' => 24000,
        ]);

        Livewire::actingAs(User::factory()->create())
            ->test('pages::history')
            ->call('showDetails', $transaction->id)
            ->assertSee('Detail Transaksi')
            ->assertSee('INV-WITH-DETAIL')
            ->assertSee('Kopi Susu')
            ->assertSee('Dibayar')
            ->assertSee('Kembalian')
            ->call('closeDetails')
            ->assertDontSee('Detail Transaksi');
    }
}
