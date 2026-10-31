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

<div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 md:space-y-8">
    {{-- Header --}}
    <div
        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
    >
        <div>
            <h1
                class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
            >
                Bahan Baku
            </h1>
            <p class="text-text-muted mt-1 text-sm md:text-base">Kelola stok bahan baku kedai Anda</p>
        </div>
        <button
            wire:click="openCreate"
            class="bg-primary hover:bg-primary-dark text-surface inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 font-semibold transition-all active:scale-95 md:px-6 md:py-3.5"
        >
            <x-lucide-plus class="h-5 w-5" />
            Tambah Bahan Baku
        </button>
    </div>

    {{-- Flash Message --}}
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
            @forelse ($ingredients as $ingredient)
                <div wire:key="ingredient-{{ $ingredient->id }}" class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-text-dark truncate text-base font-semibold">{{ $ingredient->name }}</p>
                            <p class="text-text-muted text-sm">{{ $ingredient->unit }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            @if ($ingredient->isLowStock())
                                <span
                                    class="bg-danger/10 text-danger inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap"
                                >
                                    <x-lucide-alert-triangle
                                        class="h-3.5 w-3.5"
                                    />
                                    Menipis
                                </span>
                            @else
                                <span
                                    class="bg-success/10 text-success inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap"
                                >
                                    <x-lucide-check class="h-3.5 w-3.5" />
                                    Aman
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-text-muted text-xs">Stok Saat Ini</p>
                            <p class="text-text-dark text-xl font-semibold md:text-2xl">{{ $ingredient->stock }}</p>
                        </div>
                        <div>
                            <p class="text-text-muted text-xs">Stok Minimum</p>
                            <p class="text-text-dark text-xl font-semibold md:text-2xl">{{ $ingredient->min_stock }}</p>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button
                            wire:click="openEdit({{ $ingredient->id }})"
                            class="bg-background hover:bg-accent/10 text-text-dark flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                        >
                            <x-lucide-pencil class="h-4 w-4" />
                            Edit
                        </button>
                        <button
                            wire:click="delete({{ $ingredient->id }})"
                            wire:confirm="Yakin ingin menghapus bahan baku ini?"
                            class="bg-danger/10 hover:bg-danger/20 text-danger flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                        >
                            <x-lucide-trash-2 class="h-4 w-4" />
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-text-muted p-10 text-center text-sm">
                    Belum ada bahan baku.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden overflow-x-auto sm:block">
            <table class="w-full">
                <thead>
                    <tr class="border-border bg-background border-b">
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Nama Bahan
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Satuan
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Stok Saat Ini
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Stok Minimum
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Status
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-right font-medium lg:px-8 lg:py-5"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-border divide-y">
                    @forelse ($ingredients as $ingredient)
                        <tr
                            wire:key="ingredient-{{ $ingredient->id }}"
                            class="hover:bg-background/70 transition-colors"
                        >
                            <td
                                class="text-text-dark px-6 py-4 font-medium lg:px-8 lg:py-5"
                            >
                                {{ $ingredient->name }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $ingredient->unit }}
                            </td>
                            <td
                                class="text-text-dark px-6 py-4 font-semibold lg:px-8 lg:py-5"
                            >
                                {{ $ingredient->stock }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $ingredient->min_stock }}
                            </td>
                            <td class="px-6 py-4 lg:px-8 lg:py-5">
                                @if ($ingredient->isLowStock())
                                    <span
                                        class="bg-danger/10 text-danger inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-medium"
                                    >
                                        <x-lucide-alert-triangle
                                            class="h-3.5 w-3.5"
                                        />
                                        Stok Menipis
                                    </span>
                                @else
                                    <span
                                        class="bg-success/10 text-success inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-medium"
                                    >
                                        <x-lucide-check class="h-3.5 w-3.5" />
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right lg:px-8 lg:py-5">
                                <div
                                    class="flex items-center justify-end gap-4"
                                >
                                    <button
                                        wire:click="openEdit({{ $ingredient->id }})"
                                        class="text-text-muted hover:text-primary font-medium"
                                    >
                                        <x-lucide-pencil class="h-4 w-4" />
                                    </button>
                                    <button
                                        wire:click="delete({{ $ingredient->id }})"
                                        wire:confirm="Yakin ingin menghapus bahan baku ini?"
                                        class="text-danger hover:text-danger"
                                    >
                                        <x-lucide-trash-2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="6"
                                class="text-text-muted px-8 py-16 text-center"
                            >
                                Belum ada bahan baku yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">{{ $ingredients->links() }}</div>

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
                class="bg-surface max-h-[92vh] w-full max-w-md overflow-auto rounded-t-3xl shadow-2xl sm:rounded-3xl"
                wire:click.stop
            >
                <!-- Modal Header -->
                <div
                    class="border-border bg-surface sticky top-0 z-10 flex items-center justify-between border-b px-5 py-4 md:px-8 md:py-5"
                >
                    <h2 class="text-text-dark text-xl font-bold md:text-2xl">
                        {{ $editing ? 'Edit Bahan Baku' : 'Tambah Bahan Baku' }}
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
                                >Nama Bahan Baku</label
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
                                >Satuan (gram, ml, pcs, dll)</label
                            >
                            <input
                                type="text"
                                wire:model="unit"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            />
                            @error ('unit')
                                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="text-text-dark mb-2 block text-sm font-medium"
                                    >Stok Saat Ini</label
                                >
                                <input
                                    type="number"
                                    step="0.01"
                                    wire:model="stock"
                                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                                />
                                @error ('stock')
                                    <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label
                                    class="text-text-dark mb-2 block text-sm font-medium"
                                    >Stok Minimum</label
                                >
                                <input
                                    type="number"
                                    step="0.01"
                                    wire:model="min_stock"
                                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                                />
                                @error ('min_stock')
                                    <p class="text-danger mt-1 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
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
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Bahan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
