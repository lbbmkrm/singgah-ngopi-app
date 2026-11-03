<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

new
#[Title('Kasir')]
class extends Component {

    public array $cart = [];
    public $paidAmount = null;
    public bool $showCheckout = false;
    public bool $showSuccess = false;

    public ?float $successTotal = null;
    public ?float $successPayment = null;
    public ?float $successChange = null;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

    public function addToCart(int $productId): void
    {
        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            $this->addError('product', 'Produk ini sudah tidak aktif dan tidak dapat ditambahkan ke pesanan.');
            return;
        }

        $currentQty = $this->cart[$productId]['quantity'] ?? 0;
        $nextQty = $currentQty + 1;

        if (!$this->hasSufficientStock($productId, $nextQty)) {
            $this->addError('stock', "Stok bahan baku tidak cukup untuk menambah {$product->name}.");
            return;
        }

        $this->cart[$productId] = [
            'id'       => $product->id,
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => $nextQty,
        ];
        $this->resetErrorBag('stock');
        $this->resetErrorBag('product');
    }

    public function decreaseQty($productId): void
    {
        if (!isset($this->cart[$productId])) return;

        $this->cart[$productId]['quantity']--;

        if ($this->cart[$productId]['quantity'] <= 0) {
            unset($this->cart[$productId]);
        }
    }

    public function removeFromCart($productId): void
    {
        unset($this->cart[$productId]);
    }

    public function clearCart(): void
    {
        $this->cart = [];
        session()->flash('status', 'Keranjang berhasil dikosongkan.');
    }

    protected function hasSufficientStock(int $productId, int $requestedQty): bool
    {
        $recipes = Recipe::where('product_id', $productId)->with('ingredient')->get();

        foreach ($recipes as $recipe) {
            $needed = $recipe->quantity * $requestedQty;
            if ($recipe->ingredient->stock < $needed) {
                return false;
            }
        }
        return true;
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getItemCountProperty(): int
{
    return (int) collect($this->cart)->sum('quantity');
}

    public function openCheckout(): void
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang masih kosong!');
            return;
        }
        $this->showCheckout = true;
    }

    public function closeCheckout(): void
    {
        $this->showCheckout = false;
        $this->resetErrorBag();
        $this->reset('paidAmount');
    }

    public function setQuickAmount($amount): void
    {
        $this->paidAmount = $amount;
    }

    public function setExactAmount(): void
    {
        $this->paidAmount = ceil($this->total);
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            $this->addError('cart', 'Keranjang masih kosong.');
            return;
        }

        $this->validate([
            'paidAmount' => ['required', 'numeric', 'min:' . $this->total],
        ]);

        foreach ($this->cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || !$product->is_active) {
                $this->addError('product', "Produk {$item['name']} sudah tidak aktif dan tidak dapat diproses.");
                return;
            }

            if (!$this->hasSufficientStock($productId, $item['quantity'])) {
                $this->addError('stock', "Stok tidak mencukupi untuk {$item['name']}.");
                return;
            }
        }

        DB::transaction(function () {
            $transaction = Transaction::create([
                'invoice_number'   => 'INV-' . now()->format('Ymd') . '-' . str_pad(Transaction::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
                'total_amount'     => $this->total,
                'paid_amount'      => $this->paidAmount,
                'change_amount'    => $this->paidAmount - $this->total,
                'transaction_date' => now(),
            ]);

            foreach ($this->cart as $productId => $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $productId,
                    'product_name'   => $item['name'],
                    'price'          => $item['price'],
                    'quantity'       => $item['quantity'],
                    'subtotal'       => $item['price'] * $item['quantity'],
                ]);

                $recipes = Recipe::where('product_id', $productId)->get();
                foreach ($recipes as $recipe) {
                    $recipe->ingredient()->decrement('stock', $recipe->quantity * $item['quantity']);
                }
            }
        });

        $this->successTotal = $this->total;
        $this->successPayment = $this->paidAmount;
        $this->successChange = $this->paidAmount - $this->total;

        $this->reset(['cart', 'paidAmount', 'showCheckout']);
        $this->showSuccess = true;

        session()->flash('status', 'Transaksi berhasil disimpan.');
    }

    public function with(): array
    {
        return [
            'allProducts' => Product::with('category')
                ->where('is_active', true)
                ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->orderBy('name')
                ->get(),
        ];
    }
};
?>

<div
    x-data="{
        cartOpen: false,
        desktop: window.matchMedia('(min-width: 1024px)').matches,
    }"
    x-init="
        window
            .matchMedia('(min-width: 1024px)')
            .addEventListener('change', (e) => (desktop = e.matches))
    "
    @keydown.escape.window="cartOpen = false"
    class="mx-auto max-w-7xl p-4 pb-28 lg:p-8 lg:pb-8"
>
    <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">
        {{-- ===================== MENU ===================== --}}
        <div class="min-w-0 flex-1">
            <div
                class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center md:mb-8"
            >
                <h1 class="text-text-dark text-2xl font-bold md:text-3xl">
                    Cashier
                </h1>

                <div class="relative w-full sm:max-w-md">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama produk..."
                        class="bg-background border-border focus:border-accent w-full rounded-2xl border py-3.5 pr-14 pl-5 transition md:py-4"
                    />
                    @if ($search)
                        <button
                            type="button"
                            wire:click="$set('search', '')"
                            aria-label="Hapus pencarian"
                            class="text-text-muted hover:text-text-dark absolute top-1/2 right-1.5 flex size-10 -translate-y-1/2 items-center justify-center"
                        >
                            <x-lucide-x class="h-4 w-4" />
                        </button>
                    @endif
                </div>
            </div>

            {{-- Error: sticky agar tetap terlihat saat halaman di-scroll --}}
            @foreach (['stock', 'product'] as $key)
                @error ($key)
                    <div
                        class="bg-danger/10 border-danger/20 text-danger sticky top-2 z-10 mb-4 flex items-start gap-2 rounded-2xl border p-4 text-sm shadow-sm backdrop-blur"
                    >
                        <x-lucide-alert-triangle
                            class="mt-0.5 h-5 w-5 shrink-0"
                        />
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            @endforeach

            <div
                class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4 lg:grid-cols-4"
            >
                @forelse ($allProducts as $product)
                    @php
            $qtyInCart = $cart[$product->id]['quantity'] ?? 0;
        @endphp

                    <button
                        type="button"
                        wire:key="product-{{ $product->id }}"
                        wire:click="addToCart({{ $product->id }})"
                        class="group bg-surface border-border hover:border-accent/30 relative rounded-2xl border p-2 text-left transition-all hover:shadow-md active:scale-[0.97] md:rounded-3xl"
                    >
                        {{-- Badge jumlah di keranjang --}}
                        @if ($qtyInCart > 0)
                            <span
                                class="bg-primary text-surface absolute top-3 right-3 z-10 flex h-7 min-w-7 items-center justify-center rounded-full px-2 text-xs font-bold shadow"
                            >
                                {{ $qtyInCart }}
                            </span>
                        @endif

                        <div
                            class="mb-3 overflow-hidden rounded-xl md:mb-4 md:rounded-2xl"
                        >
                            <img
                                src="{{ $product->image ? \Illuminate\Support\Facades\Storage::url($product->image) : asset('images/placeholder.png') }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                        </div>
                        <p class="text-text-dark truncate text-sm font-semibold md:text-base">{{ $product->name }}</p>
                        <p class="text-primary mt-1 text-base font-semibold md:mt-2 md:text-xl">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </button>
                @empty
                    <div
                        class="text-text-muted col-span-full py-12 text-center"
                    >
                        Produk tidak ditemukan.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ===================== KERANJANG (drawer di mobile, sidebar di lg) ===================== --}}

        {{-- Backdrop, mobile only. z-50 > sidebar layout (z-40), touch-none mencegah scroll tembus --}}
        <div
            x-show="cartOpen"
            x-transition.opacity
            @click="cartOpen = false"
            class="fixed inset-0 z-50 touch-none bg-black/50 lg:hidden"
            style="display: none"
        ></div>

        <aside
            :class="cartOpen && 'max-lg:translate-y-0!'"
            :inert="!cartOpen && !desktop"
            class="bg-surface border-border fixed inset-x-0 bottom-0 z-50 flex max-h-[85dvh] flex-col rounded-t-3xl border-t shadow-[0_-8px_30px_rgba(0,0,0,0.12)] transition-transform duration-300 max-lg:translate-y-full lg:sticky lg:top-6 lg:z-auto lg:h-fit lg:max-h-none lg:w-96 lg:rounded-3xl lg:border lg:shadow-none"
        >
            <div
                class="flex shrink-0 items-center justify-between px-5 pt-5 pb-3 lg:p-6 lg:pb-4"
            >
                <h2 class="text-xl font-semibold md:text-2xl">
                    Pesanan Saat Ini
                </h2>
                <button
                    type="button"
                    @click="cartOpen = false"
                    aria-label="Tutup keranjang"
                    class="text-text-muted hover:text-text-dark -mr-2 flex size-10 items-center justify-center lg:hidden"
                >
                    <x-lucide-x class="h-5 w-5" />
                </button>
            </div>

            {{-- min-h-0 wajib agar flex-1 bisa menyusut dan overflow bekerja --}}
            <div
                class="min-h-0 flex-1 space-y-3 overflow-y-auto overscroll-contain px-5 pb-4 lg:px-6"
            >
                @forelse ($cart as $id => $item)
                    <div
                        wire:key="cart-{{ $id }}"
                        class="bg-background rounded-2xl p-4"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-text-dark truncate font-medium">{{ $item['name'] }}</p>
                                <p class="text-text-muted text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <button
                                type="button"
                                wire:click="removeFromCart({{ $id }})"
                                aria-label="Hapus {{ $item['name'] }}"
                                class="text-danger hover:bg-danger/10 -mt-1 -mr-1 flex size-10 shrink-0 items-center justify-center rounded-xl transition"
                            >
                                <x-lucide-trash-2 class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="mt-2 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    wire:click="decreaseQty({{ $id }})"
                                    aria-label="Kurangi"
                                    class="bg-surface border-border active:bg-border flex size-10 items-center justify-center rounded-xl border transition"
                                >
                                    <x-lucide-minus class="h-4 w-4" />
                                </button>
                                <span
                                    class="w-8 text-center font-semibold"
                                    >{{ $item['quantity'] }}</span
                                >
                                <button
                                    type="button"
                                    wire:click="addToCart({{ $id }})"
                                    aria-label="Tambah"
                                    class="bg-surface border-border active:bg-border flex size-10 items-center justify-center rounded-xl border transition"
                                >
                                    <x-lucide-plus class="h-4 w-4" />
                                </button>
                            </div>
                            <p class="text-primary text-sm font-semibold md:text-base">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-text-muted py-10 text-center text-sm">Keranjang masih kosong</p>
                @endforelse
            </div>

            <div
                class="border-border shrink-0 border-t px-5 pt-4 pb-[max(1.25rem,env(safe-area-inset-bottom))] lg:px-6 lg:pb-6"
            >
                <div
                    class="flex justify-between text-lg font-semibold md:text-xl"
                >
                    <span class="text-text-dark">Total</span>
                    <span class="text-primary"
                        >Rp {{ number_format($this->total, 0, ',', '.') }}</span
                    >
                </div>

                <div class="mt-4 grid grid-cols-[auto_1fr] gap-3">
                    <button
                        type="button"
                        wire:click="clearCart"
                        @disabled (empty($cart))
                        class="border-border text-text-muted hover:bg-background min-h-12 rounded-2xl border px-5 text-sm transition disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Hapus
                    </button>
                    <button
                        type="button"
                        @disabled (empty($cart))
                        @click="
                            cartOpen = false;
                            $wire.openCheckout();
                        "
                        class="bg-primary text-surface hover:bg-primary-dark min-h-12 rounded-2xl font-semibold transition disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Bayar Sekarang
                    </button>
                </div>
            </div>
        </aside>
    </div>

    {{-- ===================== BAR RINGKAS (mobile only) ===================== --}}
    {{-- z-20 < overlay sidebar layout (z-30) agar ikut gelap saat sidebar dibuka --}}
    <div
        class="bg-surface border-border fixed inset-x-0 bottom-0 z-20 border-t px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[0_-8px_30px_rgba(0,0,0,0.08)] lg:hidden"
    >
        <button
            type="button"
            @click="cartOpen = true"
            class="bg-primary text-surface active:bg-primary-dark flex min-h-12 w-full items-center justify-between gap-3 rounded-2xl px-5 font-semibold transition"
        >
            <span class="flex items-center gap-2">
                <x-lucide-shopping-cart class="h-5 w-5" />
                {{ $this->itemCount > 0 ? $this->itemCount . ' item' : 'Keranjang kosong' }}
            </span>
            <span>Rp {{ number_format($this->total, 0, ',', '.') }}</span>
        </button>
    </div>

    {{-- ===================== MODAL PEMBAYARAN ===================== --}}
    @if ($showCheckout)
        <div
            class="fixed inset-0 z-[100] flex items-end justify-center bg-black/70 sm:items-center sm:p-4"
            wire:click="closeCheckout"
        >
            <div
                class="bg-surface flex max-h-[92dvh] w-full max-w-md flex-col rounded-t-3xl sm:rounded-3xl"
                wire:click.stop
            >
                <div
                    class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-5 md:p-8"
                >
                    <h3 class="mb-5 text-xl font-bold md:text-2xl">
                        Konfirmasi Pembayaran
                    </h3>

                    <div
                        class="bg-background mb-4 flex justify-between rounded-2xl p-5"
                    >
                        <span class="text-text-muted">Total Belanja</span>
                        <span class="font-semibold"
                            >Rp {{ number_format($this->total, 0, ',', '.') }}</span
                        >
                    </div>

                    <input
                        type="number"
                        inputmode="numeric"
                        wire:model.live.debounce.300ms="paidAmount"
                        class="bg-background border-border w-full rounded-2xl border py-5 text-center text-2xl font-semibold md:text-3xl"
                        placeholder="Masukkan jumlah uang"
                    />
                    @error ('paidAmount')
                        <p class="text-danger mt-2 text-center text-xs">{{ $message }}</p>
                    @enderror

                    @if (is_numeric($paidAmount))
                        @if ($paidAmount >= $this->total)
                            <div
                                class="bg-success/10 mt-4 rounded-2xl p-4 text-center"
                            >
                                <p class="text-success text-sm">Kembalian</p>
                                <p class="text-success text-2xl font-bold">Rp {{ number_format($paidAmount - $this->total, 0, ',', '.') }}</p>
                            </div>
                        @else
                            <div
                                class="bg-danger/10 mt-4 rounded-2xl p-4 text-center"
                            >
                                <p class="text-danger text-sm">Uang kurang</p>
                                <p class="text-danger text-2xl font-bold">Rp {{ number_format($this->total - $paidAmount, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    @endif

                    <div class="mt-5 grid grid-cols-3 gap-2 md:gap-3">
                        <button
                            type="button"
                            wire:click="setQuickAmount(50000)"
                            class="bg-background active:bg-accent/20 min-h-12 rounded-2xl text-sm"
                        >
                            50.000
                        </button>
                        <button
                            type="button"
                            wire:click="setQuickAmount(100000)"
                            class="bg-background active:bg-accent/20 min-h-12 rounded-2xl text-sm"
                        >
                            100.000
                        </button>
                        <button
                            type="button"
                            wire:click="setExactAmount"
                            class="bg-background active:bg-accent/20 min-h-12 rounded-2xl text-sm"
                        >
                            Pas
                        </button>
                    </div>
                </div>

                {{-- Aksi di luar area scroll agar selalu terlihat --}}
                <div
                    class="border-border flex shrink-0 gap-3 border-t p-4 pb-[max(1rem,env(safe-area-inset-bottom))] md:px-8"
                >
                    <button
                        type="button"
                        wire:click="closeCheckout"
                        class="border-border text-text-muted min-h-12 flex-1 rounded-2xl border"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="checkout"
                        class="bg-success text-surface min-h-12 flex-1 rounded-2xl font-medium"
                    >
                        Konfirmasi Bayar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== MODAL SUKSES ===================== --}}
    @if ($showSuccess)
        <div
            class="fixed inset-0 z-[100] flex items-end justify-center bg-black/70 sm:items-center sm:p-4"
            wire:click="$set('showSuccess', false)"
        >
            <div
                class="bg-surface max-h-[92dvh] w-full max-w-md overflow-y-auto rounded-t-3xl p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] text-center sm:rounded-3xl md:p-10"
                wire:click.stop
            >
                <div
                    class="bg-success/10 text-success mx-auto mb-5 flex size-16 items-center justify-center rounded-full md:size-20"
                >
                    <x-lucide-check class="h-8 w-8 md:h-10 md:w-10" />
                </div>
                <h3 class="text-text-dark mb-2 text-2xl font-bold md:text-3xl">
                    Pembayaran Berhasil!
                </h3>
                <p class="text-text-muted mb-6 text-sm md:text-base">Terima kasih telah berbelanja di Singgah Ngopi</p>

                <div class="bg-background mb-6 rounded-2xl p-5 text-left">
                    <div class="mb-3 flex justify-between">
                        <span class="text-text-muted">Total</span>
                        <span class="font-semibold"
                            >Rp {{ number_format($successTotal, 0, ',', '.') }}</span
                        >
                    </div>
                    <div class="flex justify-between">
                        <span class="text-text-muted">Kembalian</span>
                        <span class="text-success font-semibold"
                            >Rp {{ number_format($successChange, 0, ',', '.') }}</span
                        >
                    </div>
                </div>

                <button
                    type="button"
                    wire:click="$set('showSuccess', false)"
                    class="bg-primary text-surface min-h-12 w-full rounded-2xl font-semibold"
                >
                    Selesai
                </button>
            </div>
        </div>
    @endif
</div>
