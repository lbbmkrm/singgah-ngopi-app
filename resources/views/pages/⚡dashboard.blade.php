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
<div
    class="space-y-6 md:space-y-8"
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
                    datasets: [
                        {
                            label: 'Penjualan (Rp)',
                            data: totals,
                            borderColor: accent,
                            backgroundColor: accent.startsWith('#')
                                ? accent + '1A'
                                : accent,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { mode: 'index', intersect: false },
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: border } },
                        x: { grid: { color: border } },
                    },
                },
            });
        },
    }"
    x-init="initChart(@js($this->weeklyTrend['labels']), @js($this->weeklyTrend['totals']))"
>
    {{-- Header Dashboard --}}
    <div>
        <h1
            class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
        >
            Dashboard
        </h1>
        <p class="text-text-muted mt-1 text-sm md:text-base">Selamat datang kembali! Ringkasan hari ini.</p>
    </div>

    {{-- Kartu Ringkasan Hari Ini --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
        <div
            class="bg-surface border-border rounded-2xl border p-4 md:rounded-3xl md:p-6"
        >
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-text-muted text-xs md:text-sm">Penjualan Hari Ini</p>
                    <p class="text-text-dark mt-1 truncate text-xl font-semibold md:mt-2 md:text-3xl">
                        Rp {{ number_format($this->todaySummary['total_penjualan'], 0, ',', '.') }}
                    </p>
                </div>
                <div
                    class="bg-accent/10 text-accent flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl md:h-12 md:w-12 md:rounded-2xl"
                >
                    <x-lucide-wallet class="h-5 w-5 md:h-6 md:w-6" />
                </div>
            </div>
        </div>

        <div
            class="bg-surface border-border rounded-2xl border p-4 md:rounded-3xl md:p-6"
        >
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-text-muted text-xs md:text-sm">Jumlah Transaksi</p>
                    <p class="text-text-dark mt-1 text-xl font-semibold md:mt-2 md:text-3xl">
                        {{ $this->todaySummary['jumlah_transaksi'] }}
                    </p>
                </div>
                <div
                    class="bg-primary/10 text-primary flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl md:h-12 md:w-12 md:rounded-2xl"
                >
                    <x-lucide-bar-chart-3 class="h-5 w-5 md:h-6 md:w-6" />
                </div>
            </div>
        </div>

        <div
            class="bg-surface border-border rounded-2xl border p-4 sm:col-span-2 md:rounded-3xl md:p-6 lg:col-span-1"
        >
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-text-muted text-xs md:text-sm">Produk Terlaris</p>
                    <p class="text-text-dark mt-1 truncate text-xl font-semibold md:mt-2 md:text-3xl">
                        {{ $this->todaySummary['produk_terlaris']->product_name ?? 'Belum ada data' }}
                    </p>
                </div>
                <div
                    class="bg-warning/10 text-warning flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl md:h-12 md:w-12 md:rounded-2xl"
                >
                    <x-lucide-flame class="h-5 w-5 md:h-6 md:w-6" />
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Tren Penjualan --}}
    <div
        class="bg-surface border-border rounded-2xl border p-4 md:rounded-3xl md:p-6"
    >
        <h2
            class="text-text-dark mb-3 text-base font-semibold md:mb-4 md:text-lg"
        >
            Tren Penjualan 7 Hari Terakhir
        </h2>
        <div class="h-56 md:h-80">
            <canvas x-ref="canvas"></canvas>
        </div>
    </div>

    {{-- Peringatan Stok Menipis --}}
    <div
        class="bg-surface border-border rounded-2xl border p-4 md:rounded-3xl md:p-6"
    >
        <h2
            class="text-text-dark mb-3 text-base font-semibold md:mb-4 md:text-lg"
        >
            Peringatan Stok Menipis
        </h2>

        @forelse ($this->lowStockIngredients as $ingredient)
            <div
                class="border-border flex items-center justify-between gap-3 border-b py-3 last:border-0 md:py-4"
            >
                <div class="min-w-0">
                    <p class="text-text-dark truncate font-medium">{{ $ingredient->name }}</p>
                    <p class="text-text-muted text-xs md:text-sm">{{ $ingredient->unit }}</p>
                </div>
                <div class="flex-shrink-0 text-right">
                    <span
                        class="bg-danger/10 text-danger inline-block rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap md:px-3"
                    >
                        {{ $ingredient->stock }} {{ $ingredient->unit }} tersisa
                    </span>
                </div>
            </div>
        @empty
            <div
                class="text-text-muted flex flex-col items-center gap-2 py-10 text-center md:py-12"
            >
                <x-lucide-check-circle-2 class="text-success h-8 w-8" />
                <span class="text-sm md:text-base"
                    >Semua stok bahan baku dalam kondisi aman.</span
                >
            </div>
        @endforelse
    </div>
</div>
