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

<div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 md:space-y-8">
    <div
        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
    >
        <div>
            <h1
                class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
            >
                Kelola Kategori
            </h1>
            <p class="text-text-muted mt-1 text-sm md:text-base">Kelompokkan produk dan menu Singgah Ngopi</p>
        </div>
        <button
            wire:click="openCreate"
            class="bg-primary hover:bg-primary-dark text-surface inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 font-semibold transition-all active:scale-95 md:px-6 md:py-3.5"
        >
            <x-lucide-plus class="h-5 w-5" />
            Tambah Kategori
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

    <div
        class="bg-surface border-border overflow-hidden rounded-2xl border shadow-sm md:rounded-3xl"
    >
        <div class="divide-border block divide-y sm:hidden">
            @forelse ($categories as $category)
                <div wire:key="category-{{ $category->id }}" class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-text-dark font-semibold">{{ $category->name }}</p>
                            <p class="text-text-muted mt-1 text-sm">{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <span class="text-text-muted text-xs whitespace-nowrap"
                            >{{ $category->products_count }} produk</span
                        >
                    </div>
                    <div class="mt-4 flex gap-3">
                        <button
                            wire:click="openEdit({{ $category->id }})"
                            class="bg-background hover:bg-accent/10 text-text-dark flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                        >
                            <x-lucide-pencil class="h-4 w-4" />
                            Edit
                        </button>
                        <button
                            wire:click="delete({{ $category->id }})"
                            wire:confirm="Yakin ingin menghapus kategori ini?"
                            class="bg-danger/10 hover:bg-danger/20 text-danger flex flex-1 items-center justify-center gap-1.5 rounded-2xl py-2.5 text-sm font-medium transition"
                        >
                            <x-lucide-trash-2 class="h-4 w-4" />
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-text-muted p-10 text-center text-sm">
                    Belum ada kategori yang ditambahkan.
                </div>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto sm:block">
            <table class="w-full">
                <thead>
                    <tr class="border-border bg-background border-b">
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Nama Kategori
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Deskripsi
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-left font-medium lg:px-8 lg:py-5"
                        >
                            Jumlah Produk
                        </th>
                        <th
                            class="text-text-muted px-6 py-4 text-right font-medium lg:px-8 lg:py-5"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-border divide-y">
                    @forelse ($categories as $category)
                        <tr
                            wire:key="category-{{ $category->id }}"
                            class="hover:bg-background/70 transition-colors"
                        >
                            <td
                                class="text-text-dark px-6 py-4 font-medium lg:px-8 lg:py-5"
                            >
                                {{ $category->name }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $category->description ?: '—' }}
                            </td>
                            <td
                                class="text-text-muted px-6 py-4 lg:px-8 lg:py-5"
                            >
                                {{ $category->products_count }}
                            </td>
                            <td class="px-6 py-4 text-right lg:px-8 lg:py-5">
                                <div
                                    class="flex items-center justify-end gap-4"
                                >
                                    <button
                                        wire:click="openEdit({{ $category->id }})"
                                        aria-label="Edit {{ $category->name }}"
                                        class="text-text-muted hover:text-primary font-medium"
                                    >
                                        <x-lucide-pencil class="h-4 w-4" />
                                    </button>
                                    <button
                                        wire:click="delete({{ $category->id }})"
                                        wire:confirm="Yakin ingin menghapus kategori ini?"
                                        aria-label="Hapus {{ $category->name }}"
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
                                colspan="4"
                                class="text-text-muted px-8 py-16 text-center"
                            >
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">{{ $categories->links() }}</div>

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
                <div
                    class="border-border bg-surface sticky top-0 z-10 flex items-center justify-between border-b px-5 py-4 md:px-8 md:py-5"
                >
                    <h2 class="text-text-dark text-xl font-bold md:text-2xl">
                        {{ $editing ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </h2>
                    <button
                        wire:click="$set('showModal', false)"
                        aria-label="Tutup"
                        class="text-text-muted hover:text-text-dark flex h-9 w-9 items-center justify-center transition"
                    >
                        <x-lucide-x class="h-5 w-5" />
                    </button>
                </div>

                <div class="p-5 md:p-8">
                    <form wire:submit="save" class="space-y-5 md:space-y-6">
                        <div>
                            <label
                                for="category-name"
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Nama Kategori</label
                            >
                            <input
                                id="category-name"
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
                                for="category-description"
                                class="text-text-dark mb-2 block text-sm font-medium"
                                >Deskripsi (opsional)</label
                            >
                            <textarea
                                id="category-description"
                                wire:model="description"
                                rows="4"
                                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                            ></textarea>
                            @error ('description')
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
                                {{ $editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
