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

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 md:py-10">

    <div class="mb-6 md:mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-text-dark tracking-tight">Shop Profile</h1>
        <p class="text-sm md:text-base text-text-muted mt-1">Kelola informasi yang tampil di halaman landing page</p>
    </div>

    @if (session('status'))
        <div class="mb-6 bg-success/10 border border-success/20 text-success rounded-2xl p-4 text-sm flex items-center gap-2">
            <x-lucide-check-circle-2 class="w-5 h-5 flex-shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="bg-surface border border-border rounded-2xl md:rounded-3xl p-5 md:p-8 space-y-6 md:space-y-8">

        <!-- Status Operasional -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 md:pb-6 border-b border-border">
            <div>
                <label class="font-medium text-text-dark">Status Operasional Toko</label>
                <p class="text-sm text-text-muted">Tampilkan status buka/tutup di landing page</p>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_open" wire:model="is_open"
                       class="w-5 h-5 text-primary border-border rounded focus:ring-accent">
                <label for="is_open" class="text-sm font-medium cursor-pointer">Sedang Buka</label>
            </div>
        </div>

        <!-- Nama Toko -->
        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Nama Toko</label>
            <input type="text" wire:model="shop_name"
                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
            @error('shop_name') <p class="mt-1 text-danger text-xs">{{ $message }}</p> @enderror
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Deskripsi Toko</label>
            <textarea wire:model="description" rows="4"
                      class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition"></textarea>
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Alamat Lengkap</label>
            <textarea wire:model="address" rows="3"
                      class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition"></textarea>
        </div>

        <!-- Jam Buka -->
        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Jam Operasional</label>
            <input type="text" wire:model="opening_hours" placeholder="Senin - Minggu, 08:00 - 22:00"
                   class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
        </div>

        <!-- Sosial Media -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="flex items-center gap-1.5 text-sm font-medium text-text-dark mb-2">
                    <x-lucide-instagram class="w-4 h-4 text-text-muted" />
                    Instagram
                </label>
                <input type="text" wire:model="instagram" placeholder="@username"
                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
            </div>
            <div>
                <label class="flex items-center gap-1.5 text-sm font-medium text-text-dark mb-2">
                    <x-lucide-music-2 class="w-4 h-4 text-text-muted" />
                    TikTok
                </label>
                <input type="text" wire:model="tiktok" placeholder="@username"
                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
            </div>
            <div>
                <label class="flex items-center gap-1.5 text-sm font-medium text-text-dark mb-2">
                    <x-lucide-phone class="w-4 h-4 text-text-muted" />
                    WhatsApp
                </label>
                <input type="text" wire:model="whatsapp" placeholder="081234567890"
                       class="w-full bg-background border border-border rounded-2xl px-4 md:px-5 py-3.5 md:py-4 focus:border-accent transition">
            </div>
        </div>

        <!-- Logo -->
        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Logo Toko</label>
            <input type="file" wire:model="logo"
                   class="w-full text-sm file:mr-4 file:py-3 file:px-5 md:file:px-6 file:rounded-2xl file:border-0 file:bg-background file:text-text-dark hover:file:bg-border">

            <div wire:loading wire:target="logo" class="flex items-center gap-1.5 text-xs text-text-muted mt-2">
                <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin" />
                Mengunggah...
            </div>

            @if ($logo)
                <img src="{{ $logo->temporaryUrl() }}" class="mt-4 w-20 h-20 md:w-24 md:h-24 object-cover rounded-2xl border border-border" alt="logo preview">
            @elseif ($profile?->logo)
                <img src="{{ Storage::url($profile->logo) }}" class="mt-4 w-20 h-20 md:w-24 md:h-24 object-cover rounded-2xl border border-border" alt="logo">
            @endif

            @error('logo') <p class="mt-1 text-danger text-xs">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="w-full mt-2 md:mt-4 bg-primary hover:bg-primary-dark text-surface font-semibold py-3.5 md:py-4 rounded-2xl transition">
            Simpan Perubahan
        </button>
    </form>
</div>
