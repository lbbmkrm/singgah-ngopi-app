<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

new class extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showModal = false;
    public ?Product $editing = null;

    public $category_id = '';
    public $name = '';
    public $price = '';
    public $description = '';
    public $image = null;

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image'       => [$this->editing ? 'nullable' : 'required', 'image', 'max:2048'],
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editing', 'category_id', 'name', 'price', 'description', 'image']);
        $this->showModal = true;
    }

    public function openEdit(Product $product): void
    {
        $this->editing = $product;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->price = $product->price;
        $this->description = $product->description;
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


<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Kelola Produk</h1>
        <button wire:click="openCreate"
                class="bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-800">
            + Tambah Produk
        </button>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-left">
                <tr>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($products as $product)
                    <tr wire:key="product-{{ $product->id }}">
                        <td class="px-4 py-3">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                 class="w-12 h-12 object-cover rounded-lg">
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                        <td class="px-4 py-3 text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <button wire:click="openEdit({{ $product->id }})" class="text-gray-600 hover:text-gray-900 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $product->id }})"
                                    wire:confirm="Yakin ingin menghapus produk ini?"
                                    class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>

    {{-- Modal Tambah/Edit --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl w-full max-w-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ $editing ? 'Edit Produk' : 'Tambah Produk' }}
                </h2>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select wire:model="category_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" wire:model="name" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <input type="number" wire:model="price" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea wire:model="description" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                        <input type="file" wire:model="image" class="w-full text-sm">
                        <div wire:loading wire:target="image" class="text-xs text-gray-400 mt-1">Mengunggah...</div>
                        @if ($image) <img src="{{ $image->temporaryUrl() }}" class="mt-2 w-16 h-16 object-cover rounded-lg"> @endif
                        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Batal</button>
                        <button type="submit"
                                class="px-4 py-2 text-sm bg-gray-900 text-white rounded-lg hover:bg-gray-800">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>