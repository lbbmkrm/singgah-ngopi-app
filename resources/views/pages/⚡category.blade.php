<?php

use App\Models\Category;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new
#[Title('Kelola Kategori')]
class extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public ?Category $editing = null;

    public string $name = '';

    public string $description = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editing', 'name', 'description']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(Category $category): void
    {
        $this->editing = $category;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->editing) {
            $this->editing->update($validated);
        } else {
            Category::create($validated);
        }

        $this->showModal = false;
        $this->reset(['editing', 'name', 'description']);
        $this->resetPage();
        session()->flash('status', 'Kategori berhasil disimpan.');
    }

    public function delete(Category $category): void
    {
        if ($category->products()->exists()) {
            session()->flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');

            return;
        }

        $category->delete();
        $this->resetPage();
        session()->flash('status', 'Kategori berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'categories' => Category::withCount('products')
                ->orderBy('name')
                ->paginate(12),
        ];
    }
};

?>

<div class="space-y-6 md:space-y-8 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Kelola Kategori</h1>
            <p class="text-sm md:text-base text-text-muted mt-1">Kelompokkan produk dan menu Singgah Ngopi</p>
        </div>
        <button wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-surface font-semibold px-5 md:px-6 py-3 md:py-3.5 rounded-2xl transition-all active:scale-95">
            <x-lucide-plus class="w-5 h-5" />
            Tambah Kategori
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

    <div class="bg-surface border border-border rounded-2xl md:rounded-3xl overflow-hidden shadow-sm">
        <div class="block sm:hidden divide-y divide-border">
            @forelse ($categories as $category)
                <div wire:key="category-{{ $category->id }}" class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-text-dark">{{ $category->name }}</p>
                            <p class="text-sm text-text-muted mt-1">{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <span class="text-xs text-text-muted whitespace-nowrap">{{ $category->products_count }} produk</span>
                    </div>
                    <div class="flex gap-3 mt-4">
                        <button wire:click="openEdit({{ $category->id }})"
                                class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-background hover:bg-accent/10 text-text-dark rounded-2xl transition">
                            <x-lucide-pencil class="w-4 h-4" />
                            Edit
                        </button>
                        <button wire:click="delete({{ $category->id }})"
                                wire:confirm="Yakin ingin menghapus kategori ini?"
                                class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-sm font-medium bg-danger/10 hover:bg-danger/20 text-danger rounded-2xl transition">
                            <x-lucide-trash-2 class="w-4 h-4" />
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-text-muted text-sm">Belum ada kategori yang ditambahkan.</div>
            @endforelse
        </div>

        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-border bg-background">
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Nama Kategori</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Deskripsi</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-left text-text-muted font-medium">Jumlah Produk</th>
                    <th class="px-6 lg:px-8 py-4 lg:py-5 text-right text-text-muted font-medium">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-border">
                @forelse ($categories as $category)
                    <tr wire:key="category-{{ $category->id }}" class="hover:bg-background/70 transition-colors">
                        <td class="px-6 lg:px-8 py-4 lg:py-5 font-medium text-text-dark">{{ $category->name }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">{{ $category->description ?: '—' }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-text-muted">{{ $category->products_count }}</td>
                        <td class="px-6 lg:px-8 py-4 lg:py-5 text-right">
                            <div class="flex items-center justify-end gap-4">
                                <button wire:click="openEdit({{ $category->id }})"
                                        aria-label="Edit {{ $category->name }}"
                                        class="text-text-muted hover:text-primary font-medium">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </button>
                                <button wire:click="delete({{ $category->id }})"
                                        wire:confirm="Yakin ingin menghapus kategori ini?"
                                        aria-label="Hapus {{ $category->name }}"
                                        class="text-danger hover:text-danger">
                                    <x-lucide-trash-2 class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center text-text-muted">
                            Belum ada kategori yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">
        {{ $categories->links() }}
    </div>

    @if ($showModal)
        <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center z-[100] sm:p-4"
             wire:click="$set('showModal', false)"
             x-data
             x-init="document.body.style.overflow = 'hidden'"
             x-on:unmount="document.body.style.overflow = 'auto'">
            <div class="bg-surface rounded-t-3xl sm:rounded-3xl w-full max-w-md max-h-[92vh] overflow-auto shadow-2xl"
                 wire:click.stop>
                <div class="flex items-center justify-between border-b border-border px-5 md:px-8 py-4 md:py-5 sticky top-0 bg-surface z-10">
                    <h2 class="text-xl md:text-2xl font-bold text-text-dark">
                        {{ $editing ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </h2>
                    <button wire:click="$set('showModal', false)"
                            aria-label="Tutup"
                            class="w-9 h-9 flex items-center justify-center text-text-muted hover:text-text-dark transition">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-5 md:p-8">
                    <form wire:submit="save" class="space-y-5 md:space-y-6">
                        <div>
                            <label for="category-name" class="block text-sm font-medium text-text-dark mb-2">Nama Kategori</label>
                            <input id="category-name" type="text" wire:model="name"
                                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
                            @error('name') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="category-description" class="block text-sm font-medium text-text-dark mb-2">Deskripsi (opsional)</label>
                            <textarea id="category-description" wire:model="description" rows="4"
                                      class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition"></textarea>
                            @error('description') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3 md:gap-4 pt-4 md:pt-6">
                            <button type="button" wire:click="$set('showModal', false)"
                                    class="flex-1 py-3.5 md:py-4 text-text-muted font-medium bg-background hover:bg-border rounded-2xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 py-3.5 md:py-4 font-semibold bg-primary text-surface hover:bg-primary-dark rounded-2xl transition">
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
