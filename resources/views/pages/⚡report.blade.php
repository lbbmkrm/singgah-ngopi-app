<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Barryvdh\DomPDF\Facade\Pdf;

new
#[Title('Laporan')]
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

<div class="p-6">
    <h1 class="text-xl font-semibold text-gray-900 mb-6">Laporan Penjualan</h1>

    <div class="flex flex-wrap items-end gap-3 mb-6">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" wire:model.live="startDate" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" wire:model.live="endDate" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <button wire:click="exportPdf"
                class="px-5 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
            Export PDF
        </button>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs text-gray-500">Total Penjualan</p>
            <p class="text-2xl font-semibold text-gray-900 mt-1">
                Rp {{ number_format($this->summary['total_penjualan'] ?? 0, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs text-gray-500">Jumlah Transaksi</p>
            <p class="text-2xl font-semibold text-gray-900 mt-1">
                {{ $this->summary['jumlah_transaksi'] ?? 0 }}
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs text-gray-500">Produk Terlaris</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">
                {{ $this->summary['produk_terlaris']->product_name ?? 'Belum ada data' }}
            </p>
        </div>
    </div>

    {{-- Tabel Detail --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Invoice</th>
                <th class="px-6 py-4 text-left">Tanggal</th>
                <th class="px-6 py-4 text-left">Total</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($transactions as $trx)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $trx->invoice_number }}</td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}
                    </td>
                    <td class="px-6 py-4 font-medium">
                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
