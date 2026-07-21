<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Ingredient;

new
#[Title('Dashboard')]
class extends Component {

    public function getTodaySummaryProperty(): array
    {
        $query = Transaction::whereDate('transaction_date', today());

        return [
            'total_penjualan'  => (clone $query)->sum('total_amount'),
            'jumlah_transaksi' => (clone $query)->count(),
            'produk_terlaris'  => TransactionDetail::whereHas('transaction', fn ($q) =>
                    $q->whereDate('transaction_date', today())
                )
                ->selectRaw('product_name, SUM(quantity) as total_qty')
                ->groupBy('product_name')
                ->orderByDesc('total_qty')
                ->first(),
        ];
    }

    public function getWeeklyTrendProperty(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));

        $data = $days->map(function ($date) {
            return [
                'label' => $date->translatedFormat('d M'),
                'total' => Transaction::whereDate('transaction_date', $date)->sum('total_amount'),
            ];
        });

        return [
            'labels' => $data->pluck('label')->toArray(),
            'totals' => $data->pluck('total')->toArray(),
        ];
    }

    public function getLowStockIngredientsProperty()
    {
        return Ingredient::whereColumn('stock', '<=', 'min_stock')->get();
    }

}

?>
<div class="space-y-6 md:space-y-8"
     x-data="{
        chart: null,
        initChart(labels, totals) {
            if (this.chart) this.chart.destroy();

            const style = getComputedStyle(document.documentElement);
            const accent = style.getPropertyValue('--color-accent').trim();
            const border = style.getPropertyValue('--color-border').trim();

            this.chart = new Chart($refs.canvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: totals,
                        borderColor: accent,
                        backgroundColor: accent.startsWith('#') ? accent + '1A' : accent,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: border } },
                        x: { grid: { color: border } }
                    }
                }
            });
        }
     }"
     x-init="initChart(@js($this->weeklyTrend['labels']), @js($this->weeklyTrend['totals']))">

    {{-- Header Dashboard --}}
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Dashboard</h1>
        <p class="text-sm md:text-base text-text-muted mt-1">Selamat datang kembali! Ringkasan hari ini.</p>
    </div>

    {{-- Kartu Ringkasan Hari Ini --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-4 md:p-6">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs md:text-sm text-text-muted">Penjualan Hari Ini</p>
                    <p class="text-xl md:text-3xl font-semibold text-text-dark mt-1 md:mt-2 truncate">
                        Rp {{ number_format($this->todaySummary['total_penjualan'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-10 h-10 md:w-12 md:h-12 bg-accent/10 rounded-xl md:rounded-2xl flex items-center justify-center text-accent flex-shrink-0">
                    <x-lucide-wallet class="w-5 h-5 md:w-6 md:h-6" />
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-4 md:p-6">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs md:text-sm text-text-muted">Jumlah Transaksi</p>
                    <p class="text-xl md:text-3xl font-semibold text-text-dark mt-1 md:mt-2">
                        {{ $this->todaySummary['jumlah_transaksi'] }}
                    </p>
                </div>
                <div class="w-10 h-10 md:w-12 md:h-12 bg-primary/10 rounded-xl md:rounded-2xl flex items-center justify-center text-primary flex-shrink-0">
                    <x-lucide-bar-chart-3 class="w-5 h-5 md:w-6 md:h-6" />
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-4 md:p-6 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs md:text-sm text-text-muted">Produk Terlaris</p>
                    <p class="text-xl md:text-3xl font-semibold text-text-dark mt-1 md:mt-2 truncate">
                        {{ $this->todaySummary['produk_terlaris']->product_name ?? 'Belum ada data' }}
                    </p>
                </div>
                <div class="w-10 h-10 md:w-12 md:h-12 bg-warning/10 rounded-xl md:rounded-2xl flex items-center justify-center text-warning flex-shrink-0">
                    <x-lucide-flame class="w-5 h-5 md:w-6 md:h-6" />
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Tren Penjualan --}}
    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-text-dark mb-3 md:mb-4">Tren Penjualan 7 Hari Terakhir</h2>
        <div class="h-56 md:h-80">
            <canvas x-ref="canvas"></canvas>
        </div>
    </div>

    {{-- Peringatan Stok Menipis --}}
    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-text-dark mb-3 md:mb-4">Peringatan Stok Menipis</h2>

        @forelse ($this->lowStockIngredients as $ingredient)
            <div class="flex justify-between items-center gap-3 py-3 md:py-4 border-b border-border last:border-0">
                <div class="min-w-0">
                    <p class="font-medium text-text-dark truncate">{{ $ingredient->name }}</p>
                    <p class="text-xs md:text-sm text-text-muted">{{ $ingredient->unit }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <span class="inline-block bg-danger/10 text-danger text-xs font-medium px-2.5 md:px-3 py-1 rounded-full whitespace-nowrap">
                        {{ $ingredient->stock }} {{ $ingredient->unit }} tersisa
                    </span>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center gap-2 text-center py-10 md:py-12 text-text-muted">
                <x-lucide-check-circle-2 class="w-8 h-8 text-success" />
                <span class="text-sm md:text-base">Semua stok bahan baku dalam kondisi aman.</span>
            </div>
        @endforelse
    </div>

</div>
