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

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 md:py-8">

    <div class="flex items-center justify-between mb-6 md:mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Kelola Resep</h1>
            <p class="text-sm md:text-base text-text-muted mt-1">Tentukan komposisi bahan baku untuk setiap produk</p>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 bg-success/10 border border-success/20 text-success rounded-2xl p-4 text-sm flex items-center gap-2">
            <x-lucide-check-circle-2 class="w-5 h-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-8">

        <div class="mb-6 md:mb-8">
            <label class="block text-sm font-medium text-text-dark mb-2">Pilih Produk</label>
            <select wire:model.live="selectedProductId"
                    class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            @error('selectedProductId') <p class="mt-2 text-danger text-xs">{{ $message }}</p> @enderror
        </div>

        @if ($selectedProductId)
            <div>
                <label class="block text-sm font-medium text-text-dark mb-4">Komposisi Bahan Baku</label>

                @foreach ($rows as $i => $row)
                    <div class="flex flex-col sm:flex-row gap-3 sm:items-start mb-4 pb-4 sm:pb-0 border-b sm:border-0 border-border last:border-0" wire:key="row-{{ $i }}">
                        <div class="flex-1">
                            <select wire:model="rows.{{ $i }}.ingredient_id"
                                    class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                                <option value="">-- Pilih Bahan Baku --</option>
                                @foreach ($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">
                                        {{ $ingredient->name }} ({{ $ingredient->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-1 sm:flex-none sm:w-32">
                                <input type="number" step="0.01" wire:model="rows.{{ $i }}.quantity"
                                       placeholder="Jumlah"
                                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            </div>

                            <button type="button" wire:click="removeRow({{ $i }})"
                                    aria-label="Hapus baris"
                                    class="flex-shrink-0 w-12 sm:w-11 flex items-center justify-center text-danger hover:bg-danger/10 rounded-2xl transition">
                                <x-lucide-trash-2 class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                @endforeach

                @error('rows.*.ingredient_id') <p class="text-danger text-xs">{{ $message }}</p> @enderror
                @error('rows.*.quantity') <p class="text-danger text-xs">{{ $message }}</p> @enderror
                @error('rows') <p class="text-danger text-xs">{{ $message }}</p> @enderror

                <button type="button" wire:click="addRow"
                        class="mt-4 text-sm text-text-muted hover:text-text-dark flex items-center gap-1.5">
                    <x-lucide-plus class="w-4 h-4" /> Tambah bahan baku
                </button>
            </div>

            <button wire:click="save"
                    class="mt-8 md:mt-10 w-full bg-primary hover:bg-primary-dark text-surface font-semibold py-3.5 md:py-4 rounded-2xl transition">
                Simpan Resep
            </button>
        @else
            <div class="flex flex-col items-center gap-2 text-center py-10 md:py-12 text-text-muted">
                <x-lucide-scroll class="w-8 h-8 text-text-muted/60" />
                <span class="text-sm md:text-base">Pilih produk terlebih dahulu untuk mengatur resep.</span>
            </div>
        @endif
    </div>
</div>
