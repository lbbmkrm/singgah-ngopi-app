<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

new class extends Component {

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->password),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);

        session()->flash('status', 'Password berhasil diperbarui.');
    }

}
?>
<div class="mx-auto max-w-md rounded-xl border border-gray-200 bg-white p-6">
    <h2 class="mb-4 text-lg font-semibold text-gray-900">Ubah Password</h2>

    @if (session('status'))
        <div
            class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700"
        >
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="updatePassword" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700"
                >Password Saat Ini</label
            >
            <input
                type="password"
                wire:model="current_password"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
            />
            @error ('current_password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700"
                >Password Baru</label
            >
            <input
                type="password"
                wire:model="password"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
            />
            @error ('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700"
                >Konfirmasi Password Baru</label
            >
            <input
                type="password"
                wire:model="password_confirmation"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
            />
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-gray-900 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
        >
            Simpan Password Baru
        </button>
    </form>
</div>
