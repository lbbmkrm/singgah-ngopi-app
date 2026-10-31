<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\Recipe;

new
#[Title('Kelola Resep')]
class extends Component {

    public $selectedProductId = '';
    public array $rows = [];

    public function mount(): void
    {
        $this->rows = [['ingredient_id' => '', 'quantity' => '']];
    }

    public function updatedSelectedProductId(): void
    {
        $existing = Recipe::where('product_id', $this->selectedProductId)->get();

        $this->rows = $existing->isNotEmpty()
            ? $existing->map(fn ($r) => ['ingredient_id' => $r->ingredient_id, 'quantity' => $r->quantity])->toArray()
            : [['ingredient_id' => '', 'quantity' => '']];
    }

    public function addRow(): void
    {
        $this->rows[] = ['ingredient_id' => '', 'quantity' => ''];
    }

    public function removeRow(int $index): void
    {
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
    }

    public function rules(): array
    {
        return [
            'selectedProductId'        => ['required', 'exists:products,id'],
            'rows.*.ingredient_id'     => ['required', 'exists:ingredients,id'],
            'rows.*.quantity'          => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $ids = array_column($this->rows, 'ingredient_id');
        if (count($ids) !== count(array_unique($ids))) {
            $this->addError('rows', 'Satu bahan baku tidak boleh dipilih dua kali dalam resep yang sama.');
            return;
        }

        Recipe::where('product_id', $this->selectedProductId)->delete();

        foreach ($this->rows as $row) {
            Recipe::create([
                'product_id'    => $this->selectedProductId,
                'ingredient_id' => $row['ingredient_id'],
                'quantity'      => $row['quantity'],
            ]);
        }

        session()->flash('status', 'Resep berhasil disimpan.');
    }

    public function with(): array
    {
        return [
            'products'    => Product::orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ];
    }

};
?>

<div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 md:py-8">
    <div class="mb-6 flex items-center justify-between md:mb-8">
        <div>
            <h1
                class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
            >
                Kelola Resep
            </h1>
            <p class="text-text-muted mt-1 text-sm md:text-base">Tentukan komposisi bahan baku untuk setiap produk</p>
        </div>
    </div>

    @if (session('status'))
        <div
            class="bg-success/10 border-success/20 text-success mb-6 flex items-center gap-2 rounded-2xl border p-4 text-sm"
        >
            <x-lucide-check-circle-2 class="h-5 w-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    <div
        class="bg-surface border-border rounded-2xl border p-5 md:rounded-3xl md:p-8"
    >
        <div class="mb-6 md:mb-8">
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Pilih Produk</label
            >
            <select
                wire:model.live="selectedProductId"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
            >
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
            @error ('selectedProductId')
                <p class="text-danger mt-2 text-xs">{{ $message }}</p>
            @enderror
        </div>

        @if ($selectedProductId)
            <div>
                <label class="text-text-dark mb-4 block text-sm font-medium"
                    >Komposisi Bahan Baku</label
                >

                @foreach ($rows as $i => $row)
                    <div
                        class="border-border mb-4 flex flex-col gap-3 border-b pb-4 last:border-0 sm:flex-row sm:items-start sm:border-0 sm:pb-0"
                        wire:key="row-{{ $i }}"
                    >
                        <div class="flex-1">
                            <select
                                wire:model="rows.{{ $i }}.ingredient_id"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            >
                                <option value="">-- Pilih Bahan Baku --</option>
                                @foreach ($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">
                                        {{ $ingredient->name }} ({{ $ingredient->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-1 sm:w-32 sm:flex-none">
                                <input
                                    type="number"
                                    step="0.01"
                                    wire:model="rows.{{ $i }}.quantity"
                                    placeholder="Jumlah"
                                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                                />
                            </div>

                            <button
                                type="button"
                                wire:click="removeRow({{ $i }})"
                                aria-label="Hapus baris"
                                class="text-danger hover:bg-danger/10 flex w-12 flex-shrink-0 items-center justify-center rounded-2xl transition sm:w-11"
                            >
                                <x-lucide-trash-2 class="h-5 w-5" />
                            </button>
                        </div>
                    </div>
                @endforeach

                @error ('rows.*.ingredient_id')
                    <p class="text-danger text-xs">{{ $message }}</p>
                @enderror
                @error ('rows.*.quantity')
                    <p class="text-danger text-xs">{{ $message }}</p>
                @enderror
                @error ('rows')
                    <p class="text-danger text-xs">{{ $message }}</p>
                @enderror

                <button
                    type="button"
                    wire:click="addRow"
                    class="text-text-muted hover:text-text-dark mt-4 flex items-center gap-1.5 text-sm"
                >
                    <x-lucide-plus class="h-4 w-4" /> Tambah bahan baku
                </button>
            </div>

            <button
                wire:click="save"
                class="bg-primary hover:bg-primary-dark text-surface mt-8 w-full rounded-2xl py-3.5 font-semibold transition md:mt-10 md:py-4"
            >
                Simpan Resep
            </button>
        @else
            <div
                class="text-text-muted flex flex-col items-center gap-2 py-10 text-center md:py-12"
            >
                <x-lucide-scroll class="text-text-muted/60 h-8 w-8" />
                <span class="text-sm md:text-base"
                    >Pilih produk terlebih dahulu untuk mengatur resep.</span
                >
            </div>
        @endif
    </div>
</div>
