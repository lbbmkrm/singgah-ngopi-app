<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SalesReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_report_page()
    {
        $this->get(route('report'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_report_page()
    {
        $this->actingAs($this->user)
            ->get(route('report'))
            ->assertSuccessful();
    }

    public function test_default_date_range_is_current_month()
    {
        Livewire::actingAs($this->user)
            ->test('pages::report')
            ->assertSet('startDate', now()->startOfMonth()->toDateString())
            ->assertSet('endDate', now()->toDateString());
    }

    public function test_summary_calculates_correctly_within_date_range()
    {
        Transaction::factory()->create([
            'total_amount' => 150000,
            'transaction_date' => now(),
        ]);

        Transaction::factory()->create([
            'total_amount' => 50000,
            'transaction_date' => now()->subMonth(),
        ]);

        $component = Livewire::actingAs($this->user)
            ->test('pages::report');

        $summary = $component->get('summary');

        $this->assertEquals(150000, $summary['total_penjualan']);
        $this->assertEquals(1, $summary['jumlah_transaksi']);
    }

    public function test_identifies_best_selling_product()
    {
        $trx = Transaction::factory()->create(['transaction_date' => now()]);

        TransactionDetail::factory()->create([
            'transaction_id' => $trx->id,
            'product_name' => 'Kopi Susu',
            'quantity' => 15,
        ]);

        TransactionDetail::factory()->create([
            'transaction_id' => $trx->id,
            'product_name' => 'Americano',
            'quantity' => 5,
        ]);

        $summary = Livewire::actingAs($this->user)
            ->test('pages::report')
            ->get('summary');

        $this->assertEquals('Kopi Susu', $summary['produk_terlaris']->product_name);
    }

    public function test_only_shows_transactions_within_selected_date_range()
    {
        Transaction::factory()->create([
            'invoice_number' => 'INV-INSIDE',
            'transaction_date' => now(),
        ]);

        Transaction::factory()->create([
            'invoice_number' => 'INV-OUTSIDE',
            'transaction_date' => now()->subMonths(2),
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::report')
            ->set('startDate', now()->startOfMonth()->toDateString())
            ->set('endDate', now()->toDateString())
            ->assertSee('INV-INSIDE')
            ->assertDontSee('INV-OUTSIDE');
    }

    public function test_shows_empty_state_when_no_data_in_range()
    {
        Livewire::actingAs($this->user)
            ->test('pages::report')
            ->set('startDate', now()->addYear()->toDateString())
            ->set('endDate', now()->addYear()->addMonth()->toDateString())
            ->assertSee('Tidak ada transaksi pada periode ini');
    }

    public function test_can_export_pdf_successfully()
    {
        Transaction::factory(3)->create(['transaction_date' => now()]);

        Livewire::actingAs($this->user)
            ->test('pages::report')
            ->call('exportPdf')
            ->assertFileDownloaded();
    }

    public function test_changing_date_range_updates_data()
    {
        Transaction::factory()->create([
            'total_amount' => 75000,
            'transaction_date' => now()->subDays(5),
        ]);

        $component = Livewire::actingAs($this->user)->test('pages::report');

        // Hanya hari ini
        $component->set('startDate', now()->toDateString())
            ->set('endDate', now()->toDateString());

        $this->assertEquals(0, $component->get('summary')['jumlah_transaksi']);

        // Termasuk 5 hari lalu
        $component->set('startDate', now()->subDays(10)->toDateString());
        $this->assertEquals(1, $component->get('summary')['jumlah_transaksi']);
    }
}
