<?php

use App\Models\Transaction;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new
#[Title('Riwayat Transaksi')]
class extends Component
{
    use WithPagination;

    public string $startDate = '';

    public string $endDate = '';

    public ?int $selectedTransactionId = null;

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['startDate', 'endDate']);
        $this->resetPage();
    }

    public function showDetails(int $transactionId): void
    {
        $this->selectedTransactionId = $transactionId;
    }

    public function closeDetails(): void
    {
        $this->selectedTransactionId = null;
    }

    public function with(): array
    {
        $transactions = Transaction::query()
            ->when($this->startDate, fn ($query) => $query->whereDate('transaction_date', '>=', $this->startDate))
            ->when($this->endDate, fn ($query) => $query->whereDate('transaction_date', '<=', $this->endDate))
            ->latest('transaction_date')
            ->paginate(15);

        return [
            'transactions' => $transactions,
            'selectedTransaction' => $this->selectedTransactionId
                ? Transaction::with('details')->find($this->selectedTransactionId)
                : null,
        ];
    }
};

?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 md:py-8 space-y-6 md:space-y-8">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Riwayat Transaksi</h1>
        <p class="text-sm md:text-base text-text-muted mt-1">Lihat transaksi penjualan yang sudah tercatat.</p>
    </div>

    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-end gap-4 bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-6">
        <div class="flex-1 min-w-0 sm:flex-none">
            <label for="history-start-date" class="block text-sm font-medium text-text-dark mb-2">Dari Tanggal</label>
            <input id="history-start-date" type="date" wire:model.live="startDate"
                   class="w-full sm:w-auto bg-background border border-border rounded-2xl px-4 md:px-5 py-3 focus:border-accent transition">
        </div>
        <div class="flex-1 min-w-0 sm:flex-none">
            <label for="history-end-date" class="block text-sm font-medium text-text-dark mb-2">Sampai Tanggal</label>
            <input id="history-end-date" type="date" wire:model.live="endDate"
                   class="w-full sm:w-auto bg-background border border-border rounded-2xl px-4 md:px-5 py-3 focus:border-accent transition">
        </div>
        @if ($startDate || $endDate)
            <button type="button" wire:click="resetFilters"
                    class="px-4 py-3 text-sm font-medium text-text-muted hover:text-text-dark">
                Reset Filter
            </button>
        @endif
    </div>

    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl overflow-hidden shadow-sm">
        <div class="block sm:hidden divide-y divide-border">
            @forelse ($transactions as $transaction)
                <div wire:key="history-transaction-{{ $transaction->id }}" class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-text-dark truncate">{{ $transaction->invoice_number }}</p>
                            <p class="text-sm text-text-muted mt-1">
                                {{ $transaction->transaction_date?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
                        <p class="font-semibold text-primary whitespace-nowrap">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <button wire:click="showDetails({{ $transaction->id }})"
                            class="mt-4 w-full py-2.5 text-sm font-medium bg-background hover:bg-accent/10 text-text-dark rounded-2xl transition">
                        Lihat Detail
                    </button>
                </div>
            @empty
                <div class="p-10 text-center text-text-muted text-sm">Tidak ada transaksi pada periode ini.</div>
            @endforelse
        </div>

        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-border bg-background">
                    <th class="px-6 lg:px-8 py-4 text-left text-text-muted font-medium">Invoice</th>
                    <th class="px-6 lg:px-8 py-4 text-left text-text-muted font-medium">Tanggal</th>
                    <th class="px-6 lg:px-8 py-4 text-right text-text-muted font-medium">Total</th>
                    <th class="px-6 lg:px-8 py-4 text-right text-text-muted font-medium">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-border">
                @forelse ($transactions as $transaction)
                    <tr wire:key="history-transaction-{{ $transaction->id }}" class="hover:bg-background/70 transition-colors">
                        <td class="px-6 lg:px-8 py-4 font-medium text-text-dark">{{ $transaction->invoice_number }}</td>
                        <td class="px-6 lg:px-8 py-4 text-text-muted">
                            {{ $transaction->transaction_date?->format('d M Y, H:i') ?? '-' }}
                        </td>
                        <td class="px-6 lg:px-8 py-4 text-right font-semibold text-primary">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 lg:px-8 py-4 text-right">
                            <button wire:click="showDetails({{ $transaction->id }})"
                                    class="text-sm font-medium text-primary hover:text-accent">
                                Lihat Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center text-text-muted">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">
        {{ $transactions->links() }}
    </div>

    @if ($selectedTransaction)
        <div class="fixed inset-0 z-[100] bg-black/70 flex items-end sm:items-center justify-center sm:p-4"
             wire:click="closeDetails">
            <section role="dialog" aria-modal="true" aria-labelledby="transaction-detail-title"
                     class="bg-surface rounded-t-3xl sm:rounded-3xl w-full max-w-2xl max-h-[92vh] overflow-auto shadow-2xl"
                     wire:click.stop>
                <header class="flex items-center justify-between border-b border-border px-5 md:px-8 py-4 md:py-5 sticky top-0 bg-surface z-10">
                    <div>
                        <h2 id="transaction-detail-title" class="text-xl md:text-2xl font-bold text-text-dark">Detail Transaksi</h2>
                        <p class="text-sm text-text-muted mt-1">{{ $selectedTransaction->invoice_number }}</p>
                    </div>
                    <button wire:click="closeDetails" aria-label="Tutup detail"
                            class="w-9 h-9 flex items-center justify-center text-text-muted hover:text-text-dark transition">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </header>

                <div class="p-5 md:p-8 space-y-5">
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-text-muted">Tanggal transaksi</span>
                        <span class="text-text-dark text-right">{{ $selectedTransaction->transaction_date?->format('d M Y, H:i') ?? '-' }}</span>
                    </div>

                    <div class="border border-border rounded-2xl overflow-hidden">
                        <div class="divide-y divide-border">
                            @forelse ($selectedTransaction->details as $detail)
                                <div wire:key="transaction-detail-{{ $detail->id }}" class="p-4 flex justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="font-medium text-text-dark">{{ $detail->product_name }}</p>
                                        <p class="text-sm text-text-muted mt-1">
                                            {{ $detail->quantity }} × Rp {{ number_format($detail->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="font-semibold text-text-dark whitespace-nowrap">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <p class="p-4 text-sm text-text-muted">Tidak ada detail produk pada transaksi ini.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="space-y-3 border-t border-border pt-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Total</span>
                            <span class="font-semibold text-text-dark">Rp {{ number_format($selectedTransaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Dibayar</span>
                            <span class="text-text-dark">Rp {{ number_format($selectedTransaction->paid_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Kembalian</span>
                            <span class="text-text-dark">Rp {{ number_format($selectedTransaction->change_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endif
</div>
