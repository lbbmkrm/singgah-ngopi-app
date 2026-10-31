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

<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 md:space-y-8 md:py-8">
    <div>
        <h1
            class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
        >
            Riwayat Transaksi
        </h1>
        <p class="text-text-muted mt-1 text-sm md:text-base">Lihat transaksi penjualan yang sudah tercatat.</p>
    </div>

    <div
        class="bg-surface border-border flex flex-col gap-4 rounded-2xl border p-5 sm:flex-row sm:flex-wrap sm:items-end md:rounded-3xl md:p-6"
    >
        <div class="min-w-0 flex-1 sm:flex-none">
            <label
                for="history-start-date"
                class="text-text-dark mb-2 block text-sm font-medium"
                >Dari Tanggal</label
            >
            <input
                id="history-start-date"
                type="date"
                wire:model.live="startDate"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3 transition sm:w-auto md:px-5"
            />
        </div>
        <div class="min-w-0 flex-1 sm:flex-none">
            <label
                for="history-end-date"
                class="text-text-dark mb-2 block text-sm font-medium"
                >Sampai Tanggal</label
            >
            <input
                id="history-end-date"
                type="date"
                wire:model.live="endDate"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3 transition sm:w-auto md:px-5"
            />
        </div>
        @if ($startDate || $endDate)
            <button
                type="button"
                wire:click="resetFilters"
                class="text-text-muted hover:text-text-dark px-4 py-3 text-sm font-medium"
            >
                Reset Filter
            </button>
        @endif
    </div>

    <div
        class="bg-surface border-border overflow-hidden rounded-2xl border shadow-sm md:rounded-3xl"
    >
        <div class="divide-border block divide-y sm:hidden">
            @forelse ($transactions as $transaction)
                <div
                    wire:key="history-transaction-{{ $transaction->id }}"
                    class="p-4"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-text-dark truncate font-semibold">{{ $transaction->invoice_number }}</p>
                            <p class="text-text-muted mt-1 text-sm">
                                {{ $transaction->transaction_date?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
                        <p class="text-primary font-semibold whitespace-nowrap">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <button
                        wire:click="showDetails({{ $transaction->id }})"
                        class="bg-background hover:bg-accent/10 text-text-dark mt-4 w-full rounded-2xl py-2.5 text-sm font-medium transition"
                    >
                        Lihat Detail
                    </button>
                </div>
            @empty
                <div class="text-text-muted p-10 text-center text-sm">
                    Tidak ada transaksi pada periode ini.
                </div>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto sm:block">
            <table class="w-full">
                <thead>
                    <tr class="border-border bg-background border-b">
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8"
                        >
                            Invoice
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8"
                        >
                            Tanggal
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-right font-medium lg:px-8"
                        >
                            Total
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-right font-medium lg:px-8"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-border divide-y">
                    @forelse ($transactions as $transaction)
                        <tr
                            wire:key="history-transaction-{{ $transaction->id }}"
                            class="hover:bg-background/70 transition-colors"
                        >
                            <td
                                class="text-text-dark px-6 py-4 font-medium lg:px-8"
                            >
                                {{ $transaction->invoice_number }}
                            </td>
                            <td class="text-text-muted px-6 py-4 lg:px-8">
                                {{ $transaction->transaction_date?->format('d M Y, H:i') ?? '-' }}
                            </td>
                            <td
                                class="text-primary px-6 py-4 text-right font-semibold lg:px-8"
                            >
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right lg:px-8">
                                <button
                                    wire:click="showDetails({{ $transaction->id }})"
                                    class="text-primary hover:text-accent text-sm font-medium"
                                >
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="4"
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

    <div class="flex justify-center">{{ $transactions->links() }}</div>

    @if ($selectedTransaction)
        <div
            class="fixed inset-0 z-[100] flex items-end justify-center bg-black/70 sm:items-center sm:p-4"
            wire:click="closeDetails"
        >
            <section
                role="dialog"
                aria-modal="true"
                aria-labelledby="transaction-detail-title"
                class="bg-surface max-h-[92vh] w-full max-w-2xl overflow-auto rounded-t-3xl shadow-2xl sm:rounded-3xl"
                wire:click.stop
            >
                <header
                    class="border-border bg-surface sticky top-0 z-10 flex items-center justify-between border-b px-5 py-4 md:px-8 md:py-5"
                >
                    <div>
                        <h2
                            id="transaction-detail-title"
                            class="text-text-dark text-xl font-bold md:text-2xl"
                        >
                            Detail Transaksi
                        </h2>
                        <p class="text-text-muted mt-1 text-sm">{{ $selectedTransaction->invoice_number }}</p>
                    </div>
                    <button
                        wire:click="closeDetails"
                        aria-label="Tutup detail"
                        class="text-text-muted hover:text-text-dark flex h-9 w-9 items-center justify-center transition"
                    >
                        <x-lucide-x class="h-5 w-5" />
                    </button>
                </header>

                <div class="space-y-5 p-5 md:p-8">
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-text-muted">Tanggal transaksi</span>
                        <span
                            class="text-text-dark text-right"
                            >{{ $selectedTransaction->transaction_date?->format('d M Y, H:i') ?? '-' }}</span
                        >
                    </div>

                    <div
                        class="border-border overflow-hidden rounded-2xl border"
                    >
                        <div class="divide-border divide-y">
                            @forelse ($selectedTransaction->details as $detail)
                                <div
                                    wire:key="transaction-detail-{{ $detail->id }}"
                                    class="flex justify-between gap-4 p-4"
                                >
                                    <div class="min-w-0">
                                        <p class="text-text-dark font-medium">{{ $detail->product_name }}</p>
                                        <p class="text-text-muted mt-1 text-sm">
                                            {{ $detail->quantity }} × Rp {{ number_format($detail->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="text-text-dark font-semibold whitespace-nowrap">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-text-muted p-4 text-sm">Tidak ada detail produk pada transaksi ini.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-border space-y-3 border-t pt-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Total</span>
                            <span class="text-text-dark font-semibold"
                                >Rp {{ number_format($selectedTransaction->total_amount, 0, ',', '.') }}</span
                            >
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Dibayar</span>
                            <span class="text-text-dark"
                                >Rp {{ number_format($selectedTransaction->paid_amount, 0, ',', '.') }}</span
                            >
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-muted">Kembalian</span>
                            <span class="text-text-dark"
                                >Rp {{ number_format($selectedTransaction->change_amount, 0, ',', '.') }}</span
                            >
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endif
</div>
