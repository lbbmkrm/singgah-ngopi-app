<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Ingredient;

new
#[Title('Bahan Baku')]
class extends Component {

    use WithPagination;

    public bool $showModal = false;
    public ?Ingredient $editing = null;

    public $name = '';
    public $unit = '';
    public $stock = '';
    public $min_stock = '';

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'unit'      => ['required', 'string', 'max:50'],
            'stock'     => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editing', 'name', 'unit', 'stock', 'min_stock']);
        $this->showModal = true;
    }

    public function openEdit(Ingredient $ingredient): void
    {
        $this->editing = $ingredient;
        $this->name = $ingredient->name;
        $this->unit = $ingredient->unit;
        $this->stock = $ingredient->stock;
        $this->min_stock = $ingredient->min_stock;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->editing) {
            $this->editing->update($validated);
        } else {
            Ingredient::create($validated);
        }

        $this->showModal = false;
        session()->flash('status', 'Bahan baku berhasil disimpan.');
    }

    public function delete(Ingredient $ingredient): void
    {
        $ingredient->delete();
        session()->flash('status', 'Bahan baku berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'ingredients' => Ingredient::orderBy('name')->paginate(10),
        ];
    }

};
?>


<div class="p-4 sm:p-6 max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Kelola Bahan Baku</h1>
        <button wire:click="openCreate"
                class="w-full sm:w-auto bg-gray-900 text-white text-sm font-medium px-5 py-3 rounded-xl hover:bg-gray-800 transition-colors">
            + Tambah Bahan Baku
        </button>
    </div>

    @if (session('status'))
        <div class="mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl p-4">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <!-- Mobile Cards -->
        <div class="block sm:hidden divide-y divide-gray-100">
            @forelse ($ingredients as $ingredient)
                <div wire:key="ingredient-{{ $ingredient->id }}" class="p-5 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-900 text-base">{{ $ingredient->name }}</p>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $ingredient->unit }}</p>
                        </div>
                        <div class="text-right">
                            @if ($ingredient->isLowStock())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600">
                                    Stok Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-600">
                                    Aman
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500 text-xs">Stok Saat Ini</p>
                            <p class="font-medium text-gray-900">{{ $ingredient->stock }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Stok Minimum</p>
                            <p class="font-medium text-gray-900">{{ $ingredient->min_stock }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button wire:click="openEdit({{ $ingredient->id }})"
                                class="flex-1 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl text-sm transition-colors">
                            Edit
                        </button>
                        <button wire:click="delete({{ $ingredient->id }})"
                                wire:confirm="Yakin ingin menghapus bahan baku ini?"
                                class="flex-1 py-3 bg-red-50 hover:bg-red-100 text-red-600 font-medium rounded-xl text-sm transition-colors">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-gray-400">
                    Belum ada bahan baku.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Satuan</th>
                        <th class="px-6 py-4 text-left">Stok</th>
                        <th class="px-6 py-4 text-left">Stok Minimum</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($ingredients as $ingredient)
                        <tr wire:key="ingredient-{{ $ingredient->id }}">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $ingredient->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $ingredient->unit }}</td>
                            <td class="px-6 py-4 text-gray-600 font-medium">{{ $ingredient->stock }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $ingredient->min_stock }}</td>
                            <td class="px-6 py-4">
                                @if ($ingredient->isLowStock())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-600">
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-4">
                                <button wire:click="openEdit({{ $ingredient->id }})"
                                        class="text-gray-600 hover:text-gray-900 font-medium">Edit</button>
                                <button wire:click="delete({{ $ingredient->id }})"
                                        wire:confirm="Yakin ingin menghapus bahan baku ini?"
                                        class="text-red-600 hover:text-red-700 font-medium">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                Belum ada bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $ingredients->links() }}
    </div>

    {{-- Modal Tambah/Edit --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-auto">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-5">
                        {{ $editing ? 'Edit Bahan Baku' : 'Tambah Bahan Baku' }}
                    </h2>

                    <form wire:submit="save" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Bahan Baku</label>
                            <input type="text" wire:model="name"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-900">
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Satuan</label>
                            <input type="text" wire:model="unit" placeholder="mis. gram, ml, pcs"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-900">
                            @error('unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Saat Ini</label>
                                <input type="number" step="0.01" wire:model="stock"
                                       class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-900">
                                @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Minimum</label>
                                <input type="number" step="0.01" wire:model="min_stock"
                                       class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-900">
                                @error('min_stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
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
