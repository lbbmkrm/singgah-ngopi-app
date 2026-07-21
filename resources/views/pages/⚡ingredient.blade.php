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
        if ($ingredient->recipes()->exists()) {
            session()->flash('error', 'Bahan baku tidak dapat dihapus karena masih digunakan pada resep aktif.');
            return;
        }

        $ingredient->delete();
        session()->flash('status', 'Bahan baku berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'ingredients' => Ingredient::orderBy('name')->paginate(12),
        ];
    }

};

?>

<div class="space-y-6 md:space-y-8 max-w-7xl mx-auto px-4 sm:px-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Bahan Baku</h1>
            <p class="text-sm md:text-base text-text-muted mt-1">Kelola stok bahan baku kedai Anda</p>
        </div>
        <button wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-surface font-semibold px-5 md:px-6 py-3 md:py-3.5 rounded-2xl transition-all active:scale-95">
            <x-lucide-plus class="w-5 h-5" />
            Tambah Bahan Baku
        </button>
    </div>

    {{-- Flash Message --}}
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
            @forelse ($ingredients as $ingredient)
                <div wire:key="ingredient-{{ $ingredient->id }}" class="p-4">
                    <div class="flex justify-between items-start gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-text-dark text-base truncate">{{ $ingredient->name }}</p>
                            <p class="text-sm text-text-muted">{{ $ingredient->unit }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            @if ($ingredient->isLowStock())
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-danger/10 text-danger whitespace-nowrap">
                                    <x-lucide-alert-triangle class="w-3.5 h-3.5" />
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-success/10 text-success whitespace-nowrap">
                                    <x-lucide-check class="w-3.5 h-3.5" />
                                    Aman
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4 text-sm">
                        <div>
                            <p class="text-text-muted text-xs">Stok Saat Ini</p>
                            <p class="text-xl md:text-2xl font-semibold text-text-dark">{{ $ingredient->stock }}</p>
                        </div>
                        <div>
                            <p class="text-text-muted text-xs">Stok Minimum</p>
                            <p class="text-xl md:text-2xl font-semibold text-text-dark">{{ $ingredient->min_stock }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-5">
                        <button wire:click="openEdit({{ $ingredient->id }})"
                                class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-background hover:bg-accent/10 text-text-dark rounded-2xl transition">
                            <x-lucide-pencil class="w-4 h-4" />
                            Edit
                        </button>
                        <button wire:click="delete({{ $ingredient->id }})"
                                wire:confirm="Yakin ingin menghapus bahan baku ini?"
                                class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-danger/10 hover:bg-danger/20 text-danger rounded-2xl transition">
                            <x-lucide-trash-2 class="w-4 h-4" />
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-text-muted text-sm">Belum ada bahan baku.</div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-border bg-background">
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Nama Bahan</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Satuan</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Stok Saat Ini</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Stok Minimum</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Status</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-right text-text-muted font-medium">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-border">
                @forelse ($ingredients as $ingredient)
                    <tr wire:key="ingredient-{{ $ingredient->id }}" class="hover:bg-background/70 transition-colors">
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-medium text-text-dark">{{ $ingredient->name }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">{{ $ingredient->unit }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-semibold text-text-dark">{{ $ingredient->stock }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">{{ $ingredient->min_stock }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5">
                            @if ($ingredient->isLowStock())
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-danger/10 text-danger">
                                        <x-lucide-alert-triangle class="w-3.5 h-3.5" />
                                        Stok Menipis
                                    </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-success/10 text-success">
                                        <x-lucide-check class="w-3.5 h-3.5" />
                                        Aman
                                    </span>
                            @endif
                        </td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-right">
                            <div class="flex items-center justify-end gap-4">
                                <button wire:click="openEdit({{ $ingredient->id }})"
                                        class="text-text-muted hover:text-primary font-medium">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </button>
                                <button wire:click="delete({{ $ingredient->id }})"
                                        wire:confirm="Yakin ingin menghapus bahan baku ini?"
                                        class="text-danger hover:text-danger">
                                    <x-lucide-trash-2 class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-16 text-center text-text-muted">
                            Belum ada bahan baku yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $ingredients->links() }}
    </div>

    {{-- ==================== MODAL ==================== --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center z-[100] sm:p-4"
             wire:click="$set('showModal', false)"
             x-data
             x-init="document.body.style.overflow = 'hidden'"
             x-on:unmount="document.body.style.overflow = 'auto'">

            <div class="bg-surface rounded-t-3xl sm:rounded-3xl w-full max-w-md max-h-[92vh] overflow-auto shadow-2xl"
                 wire:click.stop>

                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b border-border px-5 md:px-8 py-4 md:py-5 sticky top-0 bg-surface z-10">
                    <h2 class="text-xl md:text-2xl font-bold text-text-dark">
                        {{ $editing ? 'Edit Bahan Baku' : 'Tambah Bahan Baku' }}
                    </h2>
                    <button wire:click="$set('showModal', false)"
                            class="w-9 h-9 flex items-center justify-center text-text-muted hover:text-text-dark transition">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-5 md:p-8">
                    <form wire:submit="save" class="space-y-5 md:space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Nama Bahan Baku</label>
                            <input type="text" wire:model="name"
                                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            @error('name') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-dark mb-2">Satuan (gram, ml, pcs, dll)</label>
                            <input type="text" wire:model="unit"
                                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            @error('unit') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-text-dark mb-2">Stok Saat Ini</label>
                                <input type="number" step="0.01" wire:model="stock"
                                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                                @error('stock') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-text-dark mb-2">Stok Minimum</label>
                                <input type="number" step="0.01" wire:model="min_stock"
                                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                                @error('min_stock') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex gap-3 md:gap-4 pt-4 md:pt-6">
                            <button type="button"
                                    wire:click="$set('showModal', false)"
                                    class="flex-1 py-3.5 md:py-4 text-text-muted font-medium bg-background hover:bg-border rounded-2xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 py-3.5 md:py-4 font-semibold bg-primary text-surface hover:bg-primary-dark rounded-2xl transition">
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Bahan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
