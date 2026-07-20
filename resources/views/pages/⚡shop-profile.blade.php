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
            } else {
                unset($validated['logo']); // jangan timpa logo lama kalau tidak ada upload baru
            }

            if ($this->profile->exists) {
                $this->profile->update($validated);
            } else {
                $this->profile = ShopProfile::create($validated);
            }

            session()->flash('status', 'Profil landing page berhasil diperbarui.');
        }

    }

?>

<div class="p-6 max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-900 mb-6">Kelola Landing Page</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">

        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <label class="block text-sm font-semibold text-gray-900">Status Operasional Toko</label>
                <p class="text-xs text-gray-500">Tampilkan toko sedang buka atau tutup di landing page.</p>
            </div>
            <div class="relative flex items-center">
                <input type="checkbox" wire:model="is_open" id="is_open" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900 h-5 w-5">
                <label for="is_open" class="ml-2 text-sm font-medium text-gray-700">Sedang Buka</label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Toko</label>
            <input type="text" wire:model="shop_name" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            @error('shop_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea wire:model="description" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <textarea wire:model="address" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jam Buka</label>
            <input type="text" wire:model="opening_hours" placeholder="mis. Senin-Minggu, 08:00-22:00"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                <input type="text" wire:model="instagram" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">TikTok</label>
                <input type="text" wire:model="tiktok" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label>
                <input type="text" wire:model="whatsapp" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
            <input type="file" wire:model="logo" class="w-full text-sm">
            <div wire:loading wire:target="logo" class="text-xs text-gray-400 mt-1">Mengunggah...</div>
            @if ($logo && in_array($logo->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif']))
                <img src="{{ $logo->temporaryUrl() }}" class="mt-2 w-16 h-16 object-cover rounded-lg" alt="logo">
            @elseif ($profile->logo)
                <img src="{{ Storage::url($profile->logo) }}" class="mt-2 w-16 h-16 object-cover rounded-lg" alt="logo">
            @endif
            @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-gray-900 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-gray-800">
            Simpan Perubahan
        </button>
    </form>
</div>
