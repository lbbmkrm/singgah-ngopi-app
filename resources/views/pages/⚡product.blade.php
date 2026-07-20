<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Product;
use App\Models\Category;

new
#[Title('Produk')]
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
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['boolean'],
            'image'       => [$this->editing ? 'nullable' : 'required', 'image', 'max:2048'],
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
        session()->flash('status', 'Produk berhasil disimpan.');
    }

    public function delete(Product $product): void
    {
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        session()->flash('status', 'Produk berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'products'   => Product::with('category')->latest()->paginate(10),
            'categories' => Category::all(),
        ];
    }
};
?>


<div class="p-4 sm:p-6 max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Kelola Produk</h1>
        <button wire:click="openCreate"
                class="w-full sm:w-auto bg-gray-900 text-white text-sm font-medium px-5 py-3 rounded-xl hover:bg-gray-800 transition-colors">
            + Tambah Produk
        </button>
    </div>

    @if (session('status'))
        <div class="mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl p-4">
            {{ session('status') }}
        </div>
    @endif

    <!-- Mobile Cards + Desktop Table -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <!-- Mobile View: Cards -->
        <div class="block sm:hidden divide-y divide-gray-100">
            @forelse ($products as $product)
                <div wire:key="product-{{ $product->id }}" class="p-4 space-y-3">
                    <div class="flex items-start gap-4">
                        <img src="{{ Storage::url($product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-16 h-16 object-cover rounded-xl flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 text-base">{{ $product->name }}</p>
                            <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                            <p class="text-lg font-medium text-gray-900 mt-1">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button wire:click="openEdit({{ $product->id }})"
                                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 rounded-xl text-sm transition-colors">
                            Edit
                        </button>
                        <button wire:click="delete({{ $product->id }})"
                                wire:confirm="Yakin ingin menghapus produk ini?"
                                class="flex-1 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-3 rounded-xl text-sm transition-colors">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400">
                    Belum ada produk.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-left">Gambar</th>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-left">Harga</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}">
                            <td class="px-6 py-4">
                                <img src="{{ Storage::url($product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-12 h-12 object-cover rounded-lg">
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $product->category->name }}</td>
                            <td class="px-6 py-4 text-gray-600 font-medium">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-4">
                                <button wire:click="openEdit({{ $product->id }})"
                                        class="text-gray-600 hover:text-gray-900 font-medium text-sm">Edit</button>
                                <button wire:click="delete({{ $product->id }})"
                                        wire:confirm="Yakin ingin menghapus produk ini?"
                                        class="text-red-600 hover:text-red-700 font-medium text-sm">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $products->links() }}
    </div>

    {{-- Modal Tambah/Edit --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-auto">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-5">
                        {{ $editing ? 'Edit Produk' : 'Tambah Produk' }}
                    </h2>

                    <form wire:submit="save" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                            <select wire:model="category_id"
                                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Produk</label>
                            <input type="text" wire:model="name"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga</label>
                            <input type="number" wire:model="price"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">
                            @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                            <textarea wire:model="description" rows="3"
                                      class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm"></textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="is_active" wire:model="is_active"
                                   class="rounded border-gray-300 text-gray-900 focus:ring-gray-900 h-4 w-4">
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-750">Menu Aktif / Tersedia</label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar</label>
                            <input type="file" wire:model="image"
                                   class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-gray-100 hover:file:bg-gray-200">
                            <div wire:loading wire:target="image" class="text-xs text-gray-400 mt-2">Mengunggah...</div>
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" class="mt-3 w-20 h-20 object-cover rounded-xl">
                            @endif
                            @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4">
                            <button type="button" wire:click="$set('showModal', false)"
                                    class="w-full sm:flex-1 py-3.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                    class="w-full sm:flex-1 py-3.5 text-sm font-medium bg-gray-900 text-white rounded-xl hover:bg-gray-800 transition-colors">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
