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
            'image' => ['nullable', 'image', 'max:2048'],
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

    public function updatedImage(): void
    {
        if (! $this->image) {
            return;
        }

        Log::info('Product image uploaded to Livewire temporary storage.', [
            'product_id' => $this->editing?->id,
            'original_name' => $this->image->getClientOriginalName(),
            'mime_type' => $this->image->getMimeType(),
            'size_bytes' => $this->image->getSize(),
        ]);
    }

    public function save(): void
    {
        Log::debug('Product save requested.', [
            'product_id' => $this->editing?->id,
            'image_selected' => (bool) $this->image,
        ]);

        $validated = $this->validate();

        if ($this->image) {
            $storedImagePath = $this->image->store('products', 'public');

            if (! $storedImagePath) {
                Log::error('Product image could not be stored on the public disk.', [
                    'product_id' => $this->editing?->id,
                    'original_name' => $this->image->getClientOriginalName(),
                    'mime_type' => $this->image->getMimeType(),
                    'size_bytes' => $this->image->getSize(),
                    'disk' => 'public',
                ]);

                session()->flash('error', 'Gambar gagal disimpan. Produk belum diperbarui.');

                return;
            }

            $validated['image'] = $storedImagePath;
        } else {
            unset($validated['image']);
        }

        if ($this->editing) {
            $oldImagePath = $this->image ? $this->editing->image : null;
            $this->editing->update($validated);

            if ($oldImagePath) {
                Storage::disk('public')->delete($oldImagePath);
            }

            $productId = $this->editing->id;
        } else {
            $productId = Product::create($validated)->id;
        }

        Log::info('Product saved.', [
            'product_id' => $productId,
            'image_selected' => (bool) $this->image,
            'image_path' => $validated['image'] ?? ($this->editing?->image),
            'disk' => $this->image ? 'public' : null,
        ]);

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

<div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 md:space-y-8">
    <div
        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
    >
        <div>
            <h1
                class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
            >
                Kelola Produk
            </h1>
            <p class="text-text-muted mt-1 text-sm md:text-base">Kelola semua menu dan produk Singgah Ngopi</p>
        </div>
        <button
            wire:click="openCreate"
            class="bg-primary hover:bg-primary-dark text-surface inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 font-semibold transition-all active:scale-95 md:px-6 md:py-3.5"
        >
            <x-lucide-plus class="h-5 w-5" />
            Tambah Produk
        </button>
    </div>

    @if (session('status'))
        <div
            class="bg-success/10 border-success/20 text-success flex items-center gap-2 rounded-2xl border p-4 text-sm"
        >
            <x-lucide-check-circle-2 class="h-5 w-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div
            class="bg-danger/10 border-danger/20 text-danger flex items-center gap-2 rounded-2xl border p-4 text-sm"
        >
            <x-lucide-alert-triangle class="h-5 w-5 flex-shrink-0" />
            {{ session('error') }}
        </div>
    @endif

    {{-- Content Container --}}
    <div
        class="bg-surface border-border overflow-hidden rounded-2xl border shadow-sm md:rounded-3xl"
    >
        <!-- Mobile Cards -->
        <div class="divide-border block divide-y sm:hidden">
            @forelse ($products as $product)
                <div wire:key="product-{{ $product->id }}" class="p-4">
                    <div class="flex gap-4">
                        <img
                            src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.png') }}"
                            alt="{{ $product->name }}"
                            class="border-border h-20 w-20 flex-shrink-0 rounded-2xl border object-cover"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="text-text-dark truncate text-base font-semibold">{{ $product->name }}</p>
                            <p class="text-text-muted truncate text-sm">{{ $product->category->name ?? '-' }}</p>
                            <span
                                class="inline-flex mt-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-success/10 text-success' : 'bg-background text-text-muted' }}"
                            >
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <p class="text-primary mt-1 text-lg font-semibold">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            <div class="mt-4 flex gap-3">
                                <button
                                    wire:click="openEdit({{ $product->id }})"
                                    class="bg-background hover:bg-accent/10 text-text-dark flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                                >
                                    <x-lucide-pencil class="h-4 w-4" />
                                    Edit
                                </button>
                                @if ($product->is_active)
                                    <button
                                        wire:click="delete({{ $product->id }})"
                                        wire:confirm="Yakin ingin menghapus produk ini?"
                                        class="bg-danger/10 hover:bg-danger/20 text-danger flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                                    >
                                        <x-lucide-trash-2 class="h-4 w-4" />
                                        Hapus
                                    </button>
                                @else
                                    <button
                                        wire:click="activate({{ $product->id }})"
                                        class="bg-success/10 hover:bg-success/20 text-success flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                                    >
                                        <x-lucide-check class="h-4 w-4" />
                                        Aktifkan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-text-muted p-10 text-center text-sm">
                    Belum ada produk yang ditambahkan.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden overflow-x-auto sm:block">
            <table class="w-full">
                <thead>
                    <tr class="border-border bg-background border-b">
                        <th
                            class="text-text-muted w-20 px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Gambar
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Nama Produk
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Kategori
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Status
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Harga
                        </th>
                        <th
                            class="text-text-muted w-32 px-6 py-4 text-right font-medium lg:px-8 lg:py-5"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-border divide-y">
                    @forelse ($products as $product)
                        <tr
                            wire:key="product-{{ $product->id }}"
                            class="hover:bg-background/70 transition-colors"
                        >
                            <td class="px-6 py-4 lg:px-8 lg:py-5">
                                <img
                                    src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.png') }}"
                                    alt="{{ $product->name }}"
                                    class="border-border h-14 w-14 rounded-2xl border object-cover"
                                />
                            </td>
                            <td
                                class="text-text-dark px-6 py-4 font-medium lg:px-8 lg:py-5"
                            >
                                {{ $product->name }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $product->category->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 lg:px-8 lg:py-5">
                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-success/10 text-success' : 'bg-background text-text-muted' }}"
                                >
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td
                                class="text-primary px-6 py-4 font-semibold lg:px-8 lg:py-5"
                            >
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right lg:px-8 lg:py-5">
                                <div
                                    class="flex items-center justify-end gap-4"
                                >
                                    <button
                                        wire:click="openEdit({{ $product->id }})"
                                        class="text-text-muted hover:text-primary font-medium"
                                    >
                                        <x-lucide-pencil class="h-4 w-4" />
                                    </button>
                                    @if ($product->is_active)
                                        <button
                                            wire:click="delete({{ $product->id }})"
                                            wire:confirm="Yakin ingin menghapus produk ini?"
                                            aria-label="Hapus {{ $product->name }}"
                                            class="text-danger hover:text-danger"
                                        >
                                            <x-lucide-trash-2 class="h-4 w-4" />
                                        </button>
                                    @else
                                        <button
                                            wire:click="activate({{ $product->id }})"
                                            aria-label="Aktifkan {{ $product->name }}"
                                            class="text-success hover:text-success"
                                        >
                                            <x-lucide-check class="h-4 w-4" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="6"
                                class="text-text-muted px-8 py-16 text-center"
                            >
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">{{ $products->links() }}</div>

    {{-- ==================== MODAL ==================== --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-[100] flex items-end justify-center bg-black/70 sm:items-center sm:p-4"
            wire:click="$set('showModal', false)"
            x-data
            x-init="document.body.style.overflow = 'hidden'"
            x-on:unmount="document.body.style.overflow = 'auto'"
        >
            <div
                class="bg-surface max-h-[92vh] w-full max-w-lg overflow-auto rounded-t-3xl shadow-2xl sm:rounded-3xl"
                wire:click.stop
            >
                <!-- Header Modal -->
                <div
                    class="border-border bg-surface sticky top-0 z-10 flex items-center justify-between border-b px-5 py-4 md:px-8 md:py-5"
                >
                    <h2 class="text-text-dark text-xl font-bold md:text-2xl">
                        {{ $editing ? 'Edit Produk' : 'Tambah Produk Baru' }}
                    </h2>
                    <button
                        wire:click="$set('showModal', false)"
                        class="text-text-muted hover:text-text-dark flex h-9 w-9 items-center justify-center transition"
                    >
                        <x-lucide-x class="h-5 w-5" />
                    </button>
                </div>

                <div class="p-5 md:p-8">
                    <form wire:submit="save" class="space-y-5 md:space-y-6">
                        <div>
                            <label
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Kategori</label
                            >
                            <select
                                wire:model="category_id"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            >
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error ('category_id')
                                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Nama Produk</label
                            >
                            <input
                                type="text"
                                wire:model="name"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            />
                            @error ('name')
                                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Harga (Rp)</label
                            >
                            <input
                                type="number"
                                wire:model="price"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            />
                            @error ('price')
                                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Deskripsi</label
                            >
                            <textarea
                                wire:model="description"
                                rows="3"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            ></textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <input
                                type="checkbox"
                                id="is_active"
                                wire:model="is_active"
                                class="text-primary border-border focus:ring-accent h-5 w-5 rounded"
                            />
                            <label
                                for="is_active"
                                class="text-text-dark cursor-pointer text-sm font-medium"
                            >
                                Produk aktif dan tersedia
                            </label>
                        </div>

                        <div>
                            <label
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Gambar Produk
                                <span
                                    class="text-text-muted text-xs font-normal"
                                    >(Opsional)</span
                                >
                            </label>
                            <input
                                type="file"
                                wire:model="image"
                                class="file:bg-background file:text-text-dark hover:file:bg-border w-full text-sm file:mr-4 file:rounded-2xl file:border-0 file:px-5 file:py-3 md:file:px-6"
                            />
                            <div
                                wire:loading
                                wire:target="image"
                                class="text-text-muted mt-2 flex items-center gap-1.5 text-xs"
                            >
                                <x-lucide-loader-2 class="h-3.5 w-3.5 animate-spin" />
                                Mengunggah gambar...
                            </div>
                            @if ($image)
                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    class="border-border mt-4 h-24 w-24 rounded-2xl border object-cover"
                                />
                            @endif
                            @error ('image')
                                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3 pt-4 md:gap-4 md:pt-6">
                            <button
                                type="button"
                                wire:click="$set('showModal', false)"
                                class="text-text-muted bg-background hover:bg-border flex-1 rounded-2xl py-3.5 font-medium transition md:py-4"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="bg-primary text-surface hover:bg-primary-dark flex-1 rounded-2xl py-3.5 font-semibold transition md:py-4"
                            >
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Produk' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
