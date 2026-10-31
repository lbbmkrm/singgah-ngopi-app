<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ShopProfile;
use Livewire\Attributes\Title;

new
#[Title('Shop Profile')]
class extends Component {

    use WithFileUploads;

    public ?ShopProfile $profile = null;

    public $shop_name = '';
    public $description = '';
    public $address = '';
    public $opening_hours = '';
    public $instagram = '';
    public $tiktok = '';
    public $whatsapp = '';
    public $is_open = true;
    public $logo = null;

    public function mount(): void
    {
        $this->profile = ShopProfile::first() ?? new ShopProfile();

        $this->shop_name = $this->profile->shop_name;
        $this->description = $this->profile->description;
        $this->address = $this->profile->address;
        $this->opening_hours = $this->profile->opening_hours;
        $this->instagram = $this->profile->instagram;
        $this->tiktok = $this->profile->tiktok;
        $this->whatsapp = $this->profile->whatsapp;
        $this->is_open = (bool) ($this->profile->is_open ?? true);
    }

    public function rules(): array
    {
        return [
            'shop_name'     => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'address'       => ['nullable', 'string'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'instagram'     => ['nullable', 'string', 'max:255'],
            'tiktok'        => ['nullable', 'string', 'max:255'],
            'whatsapp'      => ['nullable', 'string', 'max:255'],
            'is_open'       => ['boolean'],
            'logo'          => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->logo) {
            if ($this->profile->logo) {
                \Storage::disk('public')->delete($this->profile->logo);
            }
            $validated['logo'] = $this->logo->store('shop', 'public');
        }

        if ($this->profile->exists) {
            $this->profile->update($validated);
        } else {
            $this->profile = ShopProfile::create($validated);
        }

        session()->flash('status', 'Profil landing page berhasil diperbarui.');
    }

};

?>

<div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 md:py-10">
    <div class="mb-6 md:mb-8">
        <h1
            class="text-text-dark text-2xl font-bold tracking-tight md:text-3xl"
        >
            Shop Profile
        </h1>
        <p class="text-text-muted mt-1 text-sm md:text-base">Kelola informasi yang tampil di halaman landing page</p>
    </div>

    @if (session('status'))
        <div
            class="bg-success/10 border-success/20 text-success mb-6 flex items-center gap-2 rounded-2xl border p-4 text-sm"
        >
            <x-lucide-check-circle-2 class="h-5 w-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    <form
        wire:submit="save"
        class="bg-surface border-border space-y-6 rounded-2xl border p-5 md:space-y-8 md:rounded-3xl md:p-8"
    >
        <!-- Status Operasional -->
        <div
            class="border-border flex flex-col justify-between gap-3 border-b pb-5 sm:flex-row sm:items-center md:pb-6"
        >
            <div>
                <label class="text-text-dark font-medium"
                    >Status Operasional Toko</label
                >
                <p class="text-text-muted text-sm">Tampilkan status buka/tutup di landing page</p>
            </div>
            <div class="flex items-center gap-3">
                <input
                    type="checkbox"
                    id="is_open"
                    wire:model="is_open"
                    class="text-primary border-border focus:ring-accent h-5 w-5 rounded"
                />
                <label for="is_open" class="cursor-pointer text-sm font-medium"
                    >Sedang Buka</label
                >
            </div>
        </div>

        <!-- Nama Toko -->
        <div>
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Nama Toko</label
            >
            <input
                type="text"
                wire:model="shop_name"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
            />
            @error ('shop_name')
                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Deskripsi Toko</label
            >
            <textarea
                wire:model="description"
                rows="4"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
            ></textarea>
        </div>

        <!-- Alamat -->
        <div>
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Alamat Lengkap</label
            >
            <textarea
                wire:model="address"
                rows="3"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
            ></textarea>
        </div>

        <!-- Jam Buka -->
        <div>
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Jam Operasional</label
            >
            <input
                type="text"
                wire:model="opening_hours"
                placeholder="Senin - Minggu, 08:00 - 22:00"
                class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
            />
        </div>

        <!-- Sosial Media -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label
                    class="text-text-dark mb-2 flex items-center gap-1.5 text-sm font-medium"
                >
                    <x-lucide-instagram class="text-text-muted h-4 w-4" />
                    Instagram
                </label>
                <input
                    type="text"
                    wire:model="instagram"
                    placeholder="@username"
                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                />
            </div>
            <div>
                <label
                    class="text-text-dark mb-2 flex items-center gap-1.5 text-sm font-medium"
                >
                    <x-lucide-music-2 class="text-text-muted h-4 w-4" />
                    TikTok
                </label>
                <input
                    type="text"
                    wire:model="tiktok"
                    placeholder="@username"
                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                />
            </div>
            <div>
                <label
                    class="text-text-dark mb-2 flex items-center gap-1.5 text-sm font-medium"
                >
                    <x-lucide-phone class="text-text-muted h-4 w-4" />
                    WhatsApp
                </label>
                <input
                    type="text"
                    wire:model="whatsapp"
                    placeholder="081234567890"
                    class="bg-background border-border focus:border-accent w-full rounded-2xl border px-4 py-3.5 transition md:px-5 md:py-4"
                />
            </div>
        </div>

        <!-- Logo -->
        <div>
            <label class="text-text-dark mb-2 block text-sm font-medium"
                >Logo Toko</label
            >
            <input
                type="file"
                wire:model="logo"
                class="file:bg-background file:text-text-dark hover:file:bg-border w-full text-sm file:mr-4 file:rounded-2xl file:border-0 file:px-5 file:py-3 md:file:px-6"
            />

            <div
                wire:loading
                wire:target="logo"
                class="text-text-muted mt-2 flex items-center gap-1.5 text-xs"
            >
                <x-lucide-loader-2 class="h-3.5 w-3.5 animate-spin" />
                Mengunggah...
            </div>

            @if ($logo)
                <img
                    src="{{ $logo->temporaryUrl() }}"
                    class="border-border mt-4 h-20 w-20 rounded-2xl border object-cover md:h-24 md:w-24"
                    alt="logo preview"
                />
            @elseif ($profile?->logo)
                <img
                    src="{{ Storage::url($profile->logo) }}"
                    class="border-border mt-4 h-20 w-20 rounded-2xl border object-cover md:h-24 md:w-24"
                    alt="logo"
                />
            @endif

            @error ('logo')
                <p class="text-danger mt-1 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="bg-primary hover:bg-primary-dark text-surface mt-2 w-full rounded-2xl py-3.5 font-semibold transition md:mt-4 md:py-4"
        >
            Simpan Perubahan
        </button>
    </form>
</div>
