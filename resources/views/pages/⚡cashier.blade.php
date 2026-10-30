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

<div class="p-4 lg:p-8 max-w-7xl mx-auto pb-32 lg:pb-8">

    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">

        <!-- Menu Section -->
        <div class="flex-1 min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-text-dark">Cashier</h1>

                <div class="relative flex-1 max-w-md">
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Cari nama produk..."
                           class="w-full bg-background border border-border rounded-2xl pl-5 pr-11 py-3.5 md:py-4 focus:border-accent transition">
                    @if($search)
                        <button wire:click="$set('search', '')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-dark">
                            <x-lucide-x class="w-4 h-4" />
                        </button>
                    @endif
                </div>
            </div>

            @error('stock')
            <div class="mb-4 bg-danger/10 border border-danger/20 text-danger rounded-2xl p-4 text-sm flex items-center gap-2">
                <x-lucide-alert-triangle class="w-5 h-5 flex-shrink-0" />
                {{ $message }}
            </div>
            @enderror
            @error('product')
            <div class="mb-4 bg-danger/10 border border-danger/20 text-danger rounded-2xl p-4 text-sm flex items-center gap-2">
                <x-lucide-alert-triangle class="w-5 h-5 flex-shrink-0" />
                {{ $message }}
            </div>
            @enderror

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
                @forelse ($allProducts as $product)
                    <button wire:click="addToCart({{ $product->id }})"
                            class="group bg-surface border border-border hover:border-accent/30 rounded-2xl md:rounded-3xl p-2 transition-all hover:shadow-md text-left">
                        <img src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.jpg') }}"
                             alt="{{$product->name}}"
                             class="w-full aspect-square object-cover rounded-xl md:rounded-2xl mb-3 md:mb-4 group-hover:scale-105 transition">
                        <p class="font-semibold text-text-dark text-sm md:text-base truncate">{{ $product->name }}</p>
                        <p class="text-base md:text-xl font-semibold text-primary mt-1 md:mt-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </button>
                @empty
                    <div class="col-span-full text-center py-12 text-text-muted">
                        Produk tidak ditemukan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Cart Section -->
        <div class="fixed inset-x-0 bottom-0 z-40 bg-surface border-t border-border rounded-t-3xl p-5 shadow-[0_-8px_30px_rgba(0,0,0,0.08)] max-h-[80vh] flex flex-col
                    lg:static lg:inset-auto lg:z-auto lg:w-96 lg:border lg:rounded-3xl lg:p-6 lg:shadow-none lg:sticky lg:top-6 lg:max-h-none lg:h-fit">

            <!-- Drag handle, mobile only -->
            <div class="w-10 h-1.5 bg-border rounded-full mx-auto mb-4 lg:hidden"></div>

            <h2 class="text-xl md:text-2xl font-semibold mb-4 md:mb-6">Pesanan Saat Ini</h2>

            <div class="flex-1 overflow-auto space-y-3 mb-4 md:mb-6 max-h-[30vh] lg:max-h-none">
                @forelse ($cart as $id => $item)
                    <div class="bg-background rounded-2xl p-4">
                        <div class="flex justify-between items-start gap-3">
                            <div class="min-w-0">
                                <p class="font-medium text-text-dark truncate">{{ $item['name'] }}</p>
                                <p class="text-sm text-text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <button wire:click="removeFromCart({{ $id }})"
                                    class="flex-shrink-0 text-danger hover:bg-danger/10 p-1.5 rounded-lg transition">
                                <x-lucide-trash-2 class="w-4 h-4" />
                            </button>
                        </div>

                        <div class="flex justify-between items-center mt-3">
                            <div class="flex items-center gap-2">
                                <button wire:click="decreaseQty({{ $id }})"
                                        class="w-8 h-8 flex items-center justify-center bg-surface border border-border rounded-xl hover:bg-white transition">
                                    <x-lucide-minus class="w-3.5 h-3.5" />
                                </button>
                                <span class="w-6 text-center font-semibold text-sm">{{ $item['quantity'] }}</span>
                                <button wire:click="addToCart({{ $id }})"
                                        class="w-8 h-8 flex items-center justify-center bg-surface border border-border rounded-xl hover:bg-white transition">
                                    <x-lucide-plus class="w-3.5 h-3.5" />
                                </button>
                            </div>
                            <p class="font-semibold text-primary text-sm md:text-base">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-text-muted py-10 text-center text-sm">Keranjang masih kosong</p>
                @endforelse
            </div>

            <div class="border-t border-border pt-4 md:pt-6">
                <div class="flex justify-between text-lg md:text-xl font-semibold">
                    <span class="text-text-dark">Total</span>
                    <span class="text-primary">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 md:mt-8 space-y-3">
                <button wire:click="clearCart"
                        class="w-full py-3 md:py-4 border border-border rounded-2xl text-text-muted hover:bg-background transition text-sm md:text-base">
                    Hapus Semua
                </button>
                <button wire:click="openCheckout"
                        class="w-full py-3 md:py-4 bg-primary text-surface rounded-2xl font-semibold hover:bg-primary-dark transition">
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    @if ($showCheckout)
        <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center z-[100] sm:p-4"
             wire:click="$set('showCheckout', false)">
            <div class="bg-surface rounded-t-3xl sm:rounded-3xl max-w-md w-full max-h-[92vh] overflow-auto p-5 md:p-8" wire:click.stop>
                <h3 class="text-xl md:text-2xl font-bold mb-5 md:mb-6">Konfirmasi Pembayaran</h3>

                <div class="bg-background rounded-2xl p-5 md:p-6 mb-5 md:mb-6">
                    <div class="flex justify-between">
                        <span class="text-text-muted">Total Belanja</span>
                        <span class="font-semibold">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <input type="number" wire:model="paidAmount"
                       inputmode="numeric"
                       class="w-full text-2xl md:text-3xl font-semibold text-center bg-background border border-border rounded-2xl py-5 md:py-6 focus:border-accent"
                       placeholder="Masukkan jumlah uang">
                @error('paidAmount') <p class="text-danger text-xs mt-2 text-center">{{ $message }}</p> @enderror

                @if ($paidAmount)
                    <div class="mt-5 md:mt-6 p-5 md:p-6 bg-success/10 rounded-2xl text-center">
                        <p class="text-success text-sm">Kembalian</p>
                        <p class="text-2xl md:text-3xl font-bold text-success">
                            Rp {{ number_format($paidAmount - $this->total, 0, ',', '.') }}
                        </p>
                    </div>
                @endif

                <div class="grid grid-cols-3 gap-2 md:gap-3 mt-6 md:mt-8">
                    <button wire:click="setQuickAmount(50000)" class="py-3 md:py-4 bg-background hover:bg-accent/10 rounded-2xl text-xs md:text-sm">50.000</button>
                    <button wire:click="setQuickAmount(100000)" class="py-3 md:py-4 bg-background hover:bg-accent/10 rounded-2xl text-xs md:text-sm">100.000</button>
                    <button wire:click="setExactAmount" class="py-3 md:py-4 bg-background hover:bg-accent/10 rounded-2xl text-xs md:text-sm">Pas</button>
                </div>

                <div class="flex gap-3 md:gap-4 mt-8 md:mt-10">
                    <button wire:click="closeCheckout"
                            class="flex-1 py-3.5 md:py-4 border border-border rounded-2xl text-text-muted">Batal</button>
                    <button wire:click="checkout"
                            class="flex-1 py-3.5 md:py-4 bg-success text-surface rounded-2xl font-medium">Konfirmasi Bayar</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Modal -->
    @if ($showSuccess)
        <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center z-[100] sm:p-4"
             wire:click="$set('showSuccess', false)">
            <div class="bg-surface rounded-t-3xl sm:rounded-3xl max-w-md w-full p-6 md:p-10 text-center" wire:click.stop>
                <div class="w-16 h-16 md:w-20 md:h-20 bg-success/10 text-success rounded-full flex items-center justify-center mx-auto mb-5 md:mb-6">
                    <x-lucide-check class="w-8 h-8 md:w-10 md:h-10" />
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-text-dark mb-2">Pembayaran Berhasil!</h3>
                <p class="text-sm md:text-base text-text-muted mb-6 md:mb-8">Terima kasih telah berbelanja di Singgah Ngopi</p>

                <div class="bg-background rounded-2xl p-5 md:p-6 text-left mb-6 md:mb-8">
                    <div class="flex justify-between mb-3">
                        <span class="text-text-muted text-sm md:text-base">Total</span>
                        <span class="font-semibold text-sm md:text-base">Rp {{ number_format($successTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-text-muted text-sm md:text-base">Kembalian</span>
                        <span class="text-success font-semibold text-sm md:text-base">Rp {{ number_format($successChange, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button wire:click="$set('showSuccess', false)"
                        class="w-full py-3.5 md:py-4 bg-primary text-surface rounded-2xl font-semibold">
                    Selesai
                </button>
            </div>
        </div>
    @endif
</div>
