<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Barryvdh\DomPDF\Facade\Pdf;

new
#[Title('Laporan Penjualan')]
class extends Component
{
    public string $startDate = '';
    public string $endDate = '';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
    }

    protected function baseQuery()
    {
        return Transaction::whereDate('transaction_date', '>=', $this->startDate)
            ->whereDate('transaction_date', '<=', $this->endDate);
    }

    public function getSummaryProperty(): array
    {
        $query = $this->baseQuery();

        return [
            'total_penjualan' => (clone $query)->sum('total_amount'),
            'jumlah_transaksi' => (clone $query)->count(),
            'produk_terlaris' => TransactionDetail::whereHas('transaction', fn($q) =>
            $q->whereDate('transaction_date', '>=', $this->startDate)
                ->whereDate('transaction_date', '<=', $this->endDate)
            )
                ->selectRaw('product_name, SUM(quantity) as total_qty')
                ->groupBy('product_name')
                ->orderByDesc('total_qty')
                ->first(),
        ];
    }

    public function exportPdf()
    {
        $transactions = $this->baseQuery()->with('details')->get();

        $pdf = Pdf::loadView('exports.sales-report-pdf', [
            'transactions' => $transactions,
            'summary'      => $this->summary,
            'startDate'    => $this->startDate,
            'endDate'      => $this->endDate,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "laporan-penjualan-{$this->startDate}-{$this->endDate}.pdf"
        );
    }

    public function with(): array
    {
        return [
            'transactions' => $this->baseQuery()
                ->with('details')
                ->latest('transaction_date')
                ->get(),
        ];
    }
};
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 md:py-8 space-y-6 md:space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Laporan Penjualan</h1>
            <p class="text-sm md:text-base text-text-muted mt-1">Ringkasan dan detail transaksi</p>
        </div>
        <button wire:click="exportPdf"
                class="inline-flex items-center justify-center gap-2 bg-danger hover:bg-danger/90 text-white font-medium px-5 md:px-6 py-3 rounded-2xl transition">
            <x-lucide-file-down class="w-4 h-4" />
            Export PDF
        </button>
    </div>

    {{-- Filter Tanggal --}}
    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-end gap-4 bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-6">
        <div class="flex-1 min-w-0 sm:flex-none">
            <label class="block text-sm font-medium text-text-dark mb-2">Dari Tanggal</label>
            <input type="date" wire:model.live="startDate"
                   class="w-full sm:w-auto bg-background border border-border rounded-2xl px-4 md:px-5 py-3 focus:border-accent transition">
        </div>
        <div class="flex-1 min-w-0 sm:flex-none">
            <label class="block text-sm font-medium text-text-dark mb-2">Sampai Tanggal</label>
            <input type="date" wire:model.live="endDate"
                   class="w-full sm:w-auto bg-background border border-border rounded-2xl px-4 md:px-5 py-3 focus:border-accent transition">
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6">
        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-6">
            <p class="text-text-muted text-xs md:text-sm">Total Penjualan</p>
            <p class="text-2xl md:text-4xl font-semibold text-text-dark mt-2 md:mt-3 truncate">
                Rp {{ number_format($this->summary['total_penjualan'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-6">
            <p class="text-text-muted text-xs md:text-sm">Jumlah Transaksi</p>
            <p class="text-2xl md:text-4xl font-semibold text-text-dark mt-2 md:mt-3">
                {{ $this->summary['jumlah_transaksi'] ?? 0 }}
            </p>
        </div>

        <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-6">
            <p class="text-text-muted text-xs md:text-sm">Produk Terlaris</p>
            <p class="text-lg md:text-xl font-semibold text-text-dark mt-2 md:mt-3 truncate">
                {{ $this->summary['produk_terlaris']->product_name ?? 'Belum ada data' }}
            </p>
        </div>
    </div>

    {{-- Daftar Transaksi --}}
    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl overflow-hidden">

        <!-- Mobile Cards -->
        <div class="block sm:hidden divide-y divide-border">
            @forelse ($transactions as $trx)
                <div wire:key="trx-{{ $trx->id }}" class="p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-text-dark truncate">{{ $trx->invoice_number }}</p>
                        <p class="text-xs text-text-muted mt-0.5">
                            {{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}
                        </p>
                    </div>
                    <p class="font-semibold text-primary text-sm flex-shrink-0">
                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <div class="p-10 text-center text-text-muted text-sm">Tidak ada transaksi pada periode ini.</div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-border bg-background">
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Invoice</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Tanggal</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Total</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-border">
                @forelse ($transactions as $trx)
                    <tr wire:key="trx-{{ $trx->id }}" class="hover:bg-background/70 transition-colors">
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-medium">{{ $trx->invoice_number }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">
                            {{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-semibold text-primary">
                            Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-8 py-16 text-center text-text-muted">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
