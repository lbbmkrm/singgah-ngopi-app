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

<div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 md:space-y-8 md:py-8">
    <div
        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
    >
        <div>
            <h1
                class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
            >
                Laporan Penjualan
            </h1>
            <p class="text-text-muted mt-1 text-sm md:text-base">Ringkasan dan detail transaksi</p>
        </div>
        <button
            wire:click="exportPdf"
            class="bg-danger hover:bg-danger/90 inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 font-medium text-white transition md:px-6"
        >
            <x-lucide-file-down class="h-4 w-4" />
            Export PDF
        </button>
    </div>

    {{-- Filter Tanggal --}}
    <div
        class="bg-surface border-border flex flex-col gap-4 rounded-2xl border p-5 sm:flex-row sm:flex-wrap sm:items-end md:rounded-3xl md:p-6"
    >
        <div class="min-w-0 flex-1 sm:flex-none">
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Dari Tanggal</label
            >
            <input
                type="date"
                wire:model.live="startDate"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3 transition sm:w-auto md:px-5"
            />
        </div>
        <div class="min-w-0 flex-1 sm:flex-none">
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Sampai Tanggal</label
            >
            <input
                type="date"
                wire:model.live="endDate"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3 transition sm:w-auto md:px-5"
            />
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 md:gap-6">
        <div
            class="bg-surface border-border rounded-2xl border p-5 md:rounded-3xl md:p-6"
        >
            <p class="text-text-muted text-xs md:text-sm">Total Penjualan</p>
            <p class="text-text-dark mt-2 truncate text-2xl font-semibold md:mt-3 md:text-4xl">
                Rp {{ number_format($this->summary['total_penjualan'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div
            class="bg-surface border-border rounded-2xl border p-5 md:rounded-3xl md:p-6"
        >
            <p class="text-text-muted text-xs md:text-sm">Jumlah Transaksi</p>
            <p class="text-text-dark mt-2 text-2xl font-semibold md:mt-3 md:text-4xl">
                {{ $this->summary['jumlah_transaksi'] ?? 0 }}
            </p>
        </div>

        <div
            class="bg-surface border-border rounded-2xl border p-5 md:rounded-3xl md:p-6"
        >
            <p class="text-text-muted text-xs md:text-sm">Produk Terlaris</p>
            <p class="text-text-dark mt-2 truncate text-lg font-semibold md:mt-3 md:text-xl">
                {{ $this->summary['produk_terlaris']->product_name ?? 'Belum ada data' }}
            </p>
        </div>
    </div>

    {{-- Daftar Transaksi --}}
    <div
        class="bg-surface border-border overflow-hidden rounded-2xl border md:rounded-3xl"
    >
        <!-- Mobile Cards -->
        <div class="divide-border block divide-y sm:hidden">
            @forelse ($transactions as $trx)
                <div
                    wire:key="trx-{{ $trx->id }}"
                    class="flex items-center justify-between gap-3 p-4"
                >
                    <div class="min-w-0">
                        <p class="text-text-dark truncate font-medium">{{ $trx->invoice_number }}</p>
                        <p class="text-text-muted mt-0.5 text-xs">
                            {{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}
                        </p>
                    </div>
                    <p class="text-primary flex-shrink-0 text-sm font-semibold">
                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <div class="text-text-muted p-10 text-center text-sm">
                    Tidak ada transaksi pada periode ini.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden overflow-x-auto sm:block">
            <table class="w-full">
                <thead>
                    <tr class="border-border bg-background border-b">
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Invoice
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Tanggal
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Total
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-border divide-y">
                    @forelse ($transactions as $trx)
                        <tr
                            wire:key="trx-{{ $trx->id }}"
                            class="hover:bg-background/70 transition-colors"
                        >
                            <td class="px-6 py-4 font-medium lg:px-8 lg:py-5">
                                {{ $trx->invoice_number }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}
                            </td>
                            <td
                                class="text-primary px-6 py-4 font-semibold lg:px-8 lg:py-5"
                            >
                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="3"
                                class="text-text-muted px-8 py-16 text-center"
                            >
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
