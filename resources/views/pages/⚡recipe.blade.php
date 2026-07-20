<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\Recipe;

new
#[Title('Resep')]
class extends Component {

    public $selectedProductId = '';
    public array $rows = []; // [['ingredient_id' => '', 'quantity' => '']]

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
<div class="p-6 max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-900 mb-6">Kelola Resep</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk</label>
            <select wire:model.live="selectedProductId" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">-- pilih produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            @error('selectedProductId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        @if ($selectedProductId)
            <div class="space-y-3">
                <label class="block text-sm font-medium text-gray-700">Komposisi Bahan Baku</label>

                @foreach ($rows as $i => $row)
                    <div class="flex gap-2 items-start" wire:key="row-{{ $i }}">
                        <select wire:model="rows.{{ $i }}.ingredient_id"
                                class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            <option value="">-- bahan baku --</option>
                            @foreach ($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>
                            @endforeach
                        </select>

                        <input type="number" step="0.01" wire:model="rows.{{ $i }}.quantity"
                               placeholder="Jumlah"
                               class="w-28 rounded-lg border border-gray-300 px-3 py-2 text-sm">

                        <button type="button" wire:click="removeRow({{ $i }})"
                                class="text-red-500 hover:text-red-700 px-2 py-2 text-sm">✕</button>
                    </div>
                @endforeach

                @error('rows.*.ingredient_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                @error('rows.*.quantity') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                @error('rows') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <button type="button" wire:click="addRow" class="text-sm text-gray-600 hover:text-gray-900">
                    + Tambah bahan baku
                </button>
            </div>

            <button wire:click="save"
                    class="w-full bg-gray-900 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-gray-800">
                Simpan Resep
            </button>
        @endif
    </div>
</div>
