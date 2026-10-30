<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new
#[Title('Kelola Produk')]
class extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showModal = false;

    public ?Product $editing = null;

    public $category_id = '';

    public $name = '';

    public $price = '';

    public $description = '';

    public $is_active = true;

    public $image = null;

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'gt:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'image' => [$this->editing ? 'nullable' : 'required', 'image', 'max:2048'],
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editing', 'category_id', 'name', 'price', 'description', 'is_active', 'image']);
        $this->showModal = true;
    }

    public function openEdit(Product $product): void
    {
        $this->editing = $product;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->price = $product->price;
        $this->description = $product->description;
        $this->is_active = (bool) $product->is_active;
        $this->image = null;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->image) {
            $validated['image'] = $this->image->store('products', 'public');
        }

        if ($this->editing) {
            if ($this->image && $this->editing->image) {
                \Storage::disk('public')->delete($this->editing->image);
            }
            $this->editing->update($validated);
        } else {
            Product::create($validated);
        }

        $this->showModal = false;
        $this->reset(['image']);
        session()->flash('status', 'Produk berhasil disimpan.');
    }

    public function delete(Product $product): void
    {
        Log::debug('Product deletion requested.', [
            'product_id' => $product->id,
            'has_image' => (bool) $product->image,
        ]);

        try {
            $transactionDetailCount = DB::transaction(function () use ($product): int {
                $count = TransactionDetail::where('product_id', $product->id)->count();

                Log::debug('Product transaction references checked.', [
                    'product_id' => $product->id,
                    'transaction_detail_count' => $count,
                ]);

                if ($count > 0) {
                    $product->update(['is_active' => false]);
                } else {
                    $product->delete();
                }

                return $count;
            });
        } catch (QueryException $exception) {
            Log::error('Product deletion failed at database layer.', [
                'product_id' => $product->id,
                'sql_state' => $exception->errorInfo[0] ?? (string) $exception->getCode(),
                'exception_class' => $exception::class,
            ]);

            session()->flash('error', 'Produk gagal dihapus karena terjadi kesalahan database. Periksa log aplikasi.');

            return;
        }

        if ($transactionDetailCount > 0) {
            Log::info('Product deactivated because transaction history exists.', [
                'product_id' => $product->id,
                'transaction_detail_count' => $transactionDetailCount,
            ]);
            session()->flash('status', 'Produk dinonaktifkan karena sudah tercatat dalam transaksi.');

            return;
        }

        $image = $product->image;
        Log::debug('Product row deleted.', ['product_id' => $product->id]);

        if ($image && ! Storage::disk('public')->delete($image)) {
            Log::warning('Product row was deleted but its image could not be removed.', [
                'product_id' => $product->id,
                'image_path' => $image,
            ]);
        } elseif ($image) {
            Log::debug('Product image deleted.', [
                'product_id' => $product->id,
                'image_path' => $image,
            ]);
        }

        session()->flash('status', 'Produk berhasil dihapus.');
    }

    public function activate(Product $product): void
    {
        $product->update(['is_active' => true]);

        Log::info('Product activated.', ['product_id' => $product->id]);
        session()->flash('status', 'Produk berhasil diaktifkan kembali.');
    }

    public function with(): array
    {
        return [
            'products' => Product::with('category')->latest()->paginate(12),
            'categories' => Category::orderBy('name')->get(),
        ];
    }
};

?>

<div class="space-y-6 md:space-y-8 max-w-7xl mx-auto px-4 sm:px-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Kelola Produk</h1>
            <p class="text-sm md:text-base text-text-muted mt-1">Kelola semua menu dan produk Singgah Ngopi</p>
        </div>
        <button wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-surface font-semibold px-5 md:px-6 py-3 md:py-3.5 rounded-2xl transition-all active:scale-95">
            <x-lucide-plus class="w-5 h-5" />
            Tambah Produk
        </button>
    </div>

    @if (session('status'))
        <div class="bg-success/10 border border-success/20 text-success rounded-2xl p-4 text-sm flex items-center gap-2">
            <x-lucide-check-circle-2 class="w-5 h-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-danger/10 border border-danger/20 text-danger rounded-2xl p-4 text-sm flex items-center gap-2">
            <x-lucide-alert-triangle class="w-5 h-5 flex-shrink-0" />
            {{ session('error') }}
        </div>
    @endif

    {{-- Content Container --}}
    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl overflow-hidden shadow-sm">

        <!-- Mobile Cards -->
        <div class="block sm:hidden divide-y divide-border">
            @forelse ($products as $product)
                <div wire:key="product-{{ $product->id }}" class="p-4">
                    <div class="flex gap-4">
                        <img src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.jpg') }}"
                             alt="{{ $product->name }}"
                             class="w-20 h-20 object-cover rounded-2xl flex-shrink-0 border border-border">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-text-dark text-base truncate">{{ $product->name }}</p>
                            <p class="text-sm text-text-muted truncate">{{ $product->category->name ?? '-' }}</p>
                            <span class="inline-flex mt-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-success/10 text-success' : 'bg-background text-text-muted' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <p class="text-lg font-semibold text-primary mt-1">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            <div class="mt-4 flex gap-3">
                                <button wire:click="openEdit({{ $product->id }})"
                                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-background hover:bg-accent/10 text-text-dark rounded-2xl transition">
                                    <x-lucide-pencil class="w-4 h-4" />
                                    Edit
                                </button>
                                @if ($product->is_active)
                                    <button wire:click="delete({{ $product->id }})"
                                            wire:confirm="Yakin ingin menghapus produk ini?"
                                            class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-danger/10 hover:bg-danger/20 text-danger rounded-2xl transition">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                        Hapus
                                    </button>
                                @else
                                    <button wire:click="activate({{ $product->id }})"
                                            class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-success/10 hover:bg-success/20 text-success rounded-2xl transition">
                                        <x-lucide-check class="w-4 h-4" />
                                        Aktifkan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-text-muted text-sm">Belum ada produk yang ditambahkan.</div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-border bg-background">
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium w-20">Gambar</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Nama Produk</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Kategori</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Status</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Harga</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-right text-text-muted font-medium w-32">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-border">
                @forelse ($products as $product)
                    <tr wire:key="product-{{ $product->id }}" class="hover:bg-background/70 transition-colors">
                        <td class="px-6 lg:px-8 py-4 lg:py-5">
                            <img src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.jpg') }}"
                                 alt="{{ $product->name }}"
                                 class="w-14 h-14 object-cover rounded-2xl border border-border">
                        </td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-medium text-text-dark">{{ $product->name }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5">
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-success/10 text-success' : 'bg-background text-text-muted' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-semibold text-primary">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-right">
                            <div class="flex items-center justify-end gap-4">
                                <button wire:click="openEdit({{ $product->id }})"
                                        class="text-text-muted hover:text-primary font-medium">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </button>
                                @if ($product->is_active)
                                    <button wire:click="delete({{ $product->id }})"
                                            wire:confirm="Yakin ingin menghapus produk ini?"
                                            aria-label="Hapus {{ $product->name }}"
                                            class="text-danger hover:text-danger">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                    </button>
                                @else
                                    <button wire:click="activate({{ $product->id }})"
                                            aria-label="Aktifkan {{ $product->name }}"
                                            class="text-success hover:text-success">
                                        <x-lucide-check class="w-4 h-4" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-16 text-center text-text-muted">
                            Belum ada produk yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $products->links() }}
    </div>

    {{-- ==================== MODAL ==================== --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center z-[100] sm:p-4"
             wire:click="$set('showModal', false)"
             x-data
             x-init="document.body.style.overflow = 'hidden'"
             x-on:unmount="document.body.style.overflow = 'auto'">

            <div class="bg-surface rounded-t-3xl sm:rounded-3xl w-full max-w-lg max-h-[92vh] overflow-auto shadow-2xl"
                 wire:click.stop>

                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-border px-5 md:px-8 py-4 md:py-5 sticky top-0 bg-surface z-10">
                    <h2 class="text-xl md:text-2xl font-bold text-text-dark">
                        {{ $editing ? 'Edit Produk' : 'Tambah Produk Baru' }}
                    </h2>
                    <button wire:click="$set('showModal', false)"
                            class="w-9 h-9 flex items-center justify-center text-text-muted hover:text-text-dark transition">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-5 md:p-8">
                    <form wire:submit="save" class="space-y-5 md:space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Kategori</label>
                            <select wire:model="category_id"
                                    class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Nama Produk</label>
                            <input type="text" wire:model="name"
                                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            @error('name') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Harga (Rp)</label>
                            <input type="number" wire:model="price"
                                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            @error('price') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Deskripsi</label>
                            <textarea wire:model="description" rows="3"
                                      class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition"></textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="is_active" wire:model="is_active"
                                   class="w-5 h-5 text-primary border-border rounded focus:ring-accent">
                            <label for="is_active" class="text-sm font-medium text-text-dark cursor-pointer">
                                Produk aktif dan tersedia
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Gambar Produk</label>
                            <input type="file" wire:model="image"
                                   class="w-full text-sm file:mr-4 file:py-3 file:px-5 md:file:px-6 file:rounded-2xl file:border-0 file:bg-background file:text-text-dark hover:file:bg-border">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" class="mt-4 w-24 h-24 object-cover rounded-2xl border border-border">
                            @endif
                            @error('image') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3 md:gap-4 pt-4 md:pt-6">
                            <button type="button"
                                    wire:click="$set('showModal', false)"
                                    class="flex-1 py-3.5 md:py-4 text-text-muted font-medium bg-background hover:bg-border rounded-2xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 py-3.5 md:py-4 font-semibold bg-primary text-surface hover:bg-primary-dark rounded-2xl transition">
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Produk' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
