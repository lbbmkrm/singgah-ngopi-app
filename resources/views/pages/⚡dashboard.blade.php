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

<div class="p-6 space-y-6" x-data="{
    chart: null,
    initChart(labels, totals) {
        this.chart = new Chart($refs.canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan',
                    data: totals,
                    borderColor: 'rgb(17, 24, 39)',
                    backgroundColor: 'rgba(17, 24, 39, 0.05)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
}" x-init="initChart(@js($this->weeklyTrend['labels']), @js($this->weeklyTrend['totals']))">

    <h1 class="text-xl font-semibold text-gray-900">Dashboard Analisis</h1>

    {{-- Kartu Ringkasan Hari Ini --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500">Penjualan Hari Ini</p>
            <p class="text-xl font-semibold text-gray-900">
                Rp {{ number_format($this->todaySummary['total_penjualan'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500">Transaksi Hari Ini</p>
            <p class="text-xl font-semibold text-gray-900">{{ $this->todaySummary['jumlah_transaksi'] }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500">Produk Terlaris Hari Ini</p>
            <p class="text-xl font-semibold text-gray-900">
                {{ $this->todaySummary['produk_terlaris']->product_name ?? '-' }}
            </p>
        </div>
    </div>

    {{-- Grafik Tren 7 Hari --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <h2 class="text-sm font-medium text-gray-700 mb-3">Tren Penjualan 7 Hari Terakhir</h2>
        <canvas x-ref="canvas" height="80"></canvas>
    </div>

    {{-- Peringatan Stok Menipis --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <h2 class="text-sm font-medium text-gray-700 mb-3">Peringatan Stok Menipis</h2>
        @forelse ($this->lowStockIngredients as $ingredient)
            <div class="flex justify-between items-center py-2 border-b border-gray-100 text-sm last:border-0">
                <span class="text-gray-800">{{ $ingredient->name }}</span>
                <span class="text-red-600 font-medium">{{ $ingredient->stock }} {{ $ingredient->unit }} tersisa</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Semua stok bahan baku dalam kondisi aman.</p>
        @endforelse
    </div>

</div>
