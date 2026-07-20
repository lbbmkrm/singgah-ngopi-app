<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $this->actingAs($this->user)
            ->get(route('dashboard'))
            ->assertSuccessful();
    }

    public function test_today_summary_only_counts_todays_transactions(): void
    {
        Transaction::factory()->create([
            'total_amount'     => 50000,
            'transaction_date' => today(),
        ]);
        Transaction::factory()->create([
            'total_amount'     => 999999,
            'transaction_date' => today()->subDay(),
        ]);

        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $summary = $component->get('todaySummary');

        $this->assertEquals(50000, $summary['total_penjualan']);
        $this->assertEquals(1, $summary['jumlah_transaksi']);
    }

    public function test_today_summary_identifies_best_selling_product_today(): void
    {
        $trx = Transaction::factory()->create(['transaction_date' => today()]);

        TransactionDetail::factory()->create([
            'transaction_id' => $trx->id,
            'product_name'   => 'Kopi Susu',
            'quantity'       => 8,
        ]);
        TransactionDetail::factory()->create([
            'transaction_id' => $trx->id,
            'product_name'   => 'Americano',
            'quantity'       => 2,
        ]);

        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $summary = $component->get('todaySummary');

        $this->assertEquals('Kopi Susu', $summary['produk_terlaris']->product_name);
    }

    public function test_today_summary_is_zero_when_no_transactions_today(): void
    {
        Transaction::factory()->create(['transaction_date' => today()->subDays(2)]);

        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $summary = $component->get('todaySummary');

        $this->assertEquals(0, $summary['total_penjualan']);
        $this->assertEquals(0, $summary['jumlah_transaksi']);
        $this->assertNull($summary['produk_terlaris']);
    }

    public function test_weekly_trend_returns_seven_days_of_labels_and_totals(): void
    {
        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $trend = $component->get('weeklyTrend');

        $this->assertCount(7, $trend['labels']);
        $this->assertCount(7, $trend['totals']);
    }

    public function test_weekly_trend_sums_transactions_per_day_correctly(): void
    {
        Transaction::factory()->create([
            'total_amount'     => 30000,
            'transaction_date' => today(),
        ]);
        Transaction::factory()->create([
            'total_amount'     => 20000,
            'transaction_date' => today(),
        ]);

        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $trend = $component->get('weeklyTrend');

        $this->assertEquals(50000, end($trend['totals']));
    }

    public function test_weekly_trend_excludes_transactions_older_than_seven_days(): void
    {
        Transaction::factory()->create([
            'total_amount'     => 100000,
            'transaction_date' => today()->subDays(10),
        ]);

        $component = Livewire::actingAs($this->user)->test('pages::dashboard');
        $trend = $component->get('weeklyTrend');

        $this->assertEquals(0, array_sum($trend['totals']));
    }

    public function test_low_stock_ingredients_lists_items_at_or_below_minimum(): void
    {
        $low = Ingredient::factory()->create([
            'name'      => 'Gula Aren',
            'stock'     => 100,
            'min_stock' => 500,
        ]);
        $safe = Ingredient::factory()->create([
            'name'      => 'Susu',
            'stock'     => 5000,
            'min_stock' => 500,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::dashboard')
            ->assertSee('Gula Aren')
            ->assertDontSee('Susu');
    }

    public function test_low_stock_shows_empty_state_when_all_stock_is_safe(): void
    {
        Ingredient::factory()->create(['stock' => 5000, 'min_stock' => 500]);

        Livewire::actingAs($this->user)
            ->test('pages::dashboard')
            ->assertSee('Semua stok bahan baku dalam kondisi aman');
    }

    public function test_ingredient_exactly_at_minimum_stock_is_flagged_low(): void
    {
        Ingredient::factory()->create([
            'name'      => 'Kopi Bubuk',
            'stock'     => 500,
            'min_stock' => 500,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::dashboard')
            ->assertSee('Kopi Bubuk');
    }
}
