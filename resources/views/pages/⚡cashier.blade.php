<?php

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

new class extends Component {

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
        session()->flash('success', 'Keranjang berhasil dikosongkan.');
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
            $this->addError('cart', 'Keranjang masih kosong. Silakan tambahkan produk terlebih dahulu.');
            return;
        }

        $this->validate([
            'paidAmount' => ['required', 'numeric', 'min:' . $this->total],
        ]);

        foreach ($this->cart as $productId => $item) {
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

        session()->flash('success', 'Transaksi berhasil disimpan.');
    }

    public function with(): array
    {
        return [
            'allProducts' => Product::with('category')
                ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->orderBy('name')
                ->get(),
        ];
    }
};
?>

<div class="p-4 lg:p-6 max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Menu Section -->
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                <h1 class="text-2xl font-semibold text-gray-900">Cashier</h1>
                
                <div class="relative flex-1 max-w-md">
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Cari nama produk..." 
                           class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-gray-500">
                    @if($search)
                        <button wire:click="$set('search', '')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            ✕
                        </button>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse ($allProducts as $product)
                    <button wire:click="addToCart({{ $product->id }})"
                            class="bg-white border border-gray-200 rounded-2xl p-4 hover:shadow-md transition text-left">
                        <img src="{{ Storage::url($product->image) }}" 
                             class="w-full aspect-square object-cover rounded-xl mb-3">
                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                        <p class="text-lg font-semibold text-gray-700 mt-1">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </button>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Produk tidak ditemukan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Cart Section -->
        <div class="lg:w-96 bg-white border border-gray-200 rounded-3xl p-6 flex flex-col">
            <h2 class="text-xl font-semibold mb-4">Pesanan Saat Ini</h2>

            <div class="flex-1 overflow-auto space-y-4">
                @forelse ($cart as $id => $item)
                    <div class="flex justify-between items-center bg-gray-50 rounded-2xl p-4">
                        <div class="flex-1">
                            <p class="font-medium">{{ $item['name'] }}</p>
                            <p class="text-sm text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <button wire:click="decreaseQty({{ $id }})" 
                                    class="w-9 h-9 flex items-center justify-center bg-white border border-gray-300 rounded-xl text-xl font-light hover:bg-gray-100">
                                −
                            </button>
                            <span class="w-8 text-center font-semibold">{{ $item['quantity'] }}</span>
                            <button wire:click="addToCart({{ $id }})" 
                                    class="w-9 h-9 flex items-center justify-center bg-white border border-gray-300 rounded-xl text-xl font-light hover:bg-gray-100">
                                +
                            </button>
                        </div>

                        <div class="text-right ml-4">
                            <p class="font-semibold">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                            <button wire:click="removeFromCart({{ $id }})" 
                                    class="text-red-500 text-xs mt-1 hover:text-red-600">Hapus</button>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 py-8 text-center">Belum ada pesanan</p>
                @endforelse
            </div>

            <div class="border-t pt-4 mt-4">
                <div class="flex justify-between text-lg font-semibold">
                    <span>Total</span>
                    <span>Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                <button wire:click="clearCart" 
                        class="w-full py-3 border border-gray-300 rounded-2xl text-gray-600 hover:bg-gray-50">
                    Hapus Semua
                </button>
                <button wire:click="openCheckout" 
                        class="w-full py-4 bg-gray-900 text-white rounded-2xl font-medium">
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    @if ($showCheckout)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6">
                <h3 class="text-xl font-bold mb-6">Konfirmasi Pembayaran</h3>
                
                @error('cart')
                    <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded-2xl mb-4">
                        {{ $message }}
                    </div>
                @enderror

                <div class="bg-gray-50 rounded-2xl p-4 mb-6">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Total</span>
                        <span class="font-bold">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <input type="number" wire:model="paidAmount" 
                       class="w-full text-2xl font-semibold text-center border border-gray-300 rounded-2xl py-4 focus:outline-none"
                       placeholder="Masukkan jumlah uang">

                @if ($paidAmount)
                    <div class="mt-4 p-4 bg-green-50 rounded-2xl text-center">
                        <p class="text-sm text-green-600">Kembalian</p>
                        <p class="text-2xl font-bold text-green-700">
                            Rp {{ number_format($paidAmount - $this->total, 0, ',', '.') }}
                        </p>
                    </div>
                @endif

                <div class="grid grid-cols-3 gap-3 mt-6">
                    <button wire:click="setQuickAmount(50000)" class="py-3 bg-gray-100 hover:bg-gray-200 rounded-2xl text-sm">50.000</button>
                    <button wire:click="setQuickAmount(100000)" class="py-3 bg-gray-100 hover:bg-gray-200 rounded-2xl text-sm">100.000</button>
                    <button wire:click="setExactAmount" class="py-3 bg-gray-100 hover:bg-gray-200 rounded-2xl text-sm">Pas</button>
                </div>

                <div class="flex gap-3 mt-8">
                    <button wire:click="closeCheckout" 
                            class="flex-1 py-4 border border-gray-300 rounded-2xl">Batal</button>
                    <button wire:click="checkout" 
                            class="flex-1 py-4 bg-green-600 text-white rounded-2xl">Konfirmasi</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Modal -->
    @if ($showSuccess)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-8 text-center">
                <div class="text-green-500 text-6xl mb-4">✓</div>
                <h3 class="text-2xl font-bold mb-2">Pembayaran Berhasil!</h3>
                <p class="text-gray-600 mb-6">Transaksi telah diproses</p>

                <div class="bg-gray-50 rounded-2xl p-5 text-left mb-6">
                    <div class="flex justify-between mb-2">
                        <span>Total</span>
                        <span>Rp {{ number_format($successTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Kembalian</span>
                        <span class="text-green-600">Rp {{ number_format($successChange, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button wire:click="$set('showSuccess', false)" 
                        class="w-full py-4 bg-gray-900 text-white rounded-2xl">Selesai</button>
            </div>
        </div>
    @endif
</div>