<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts::auth')] 
class extends Component
{
    public string $username = '';
    public string $password = '';
    public function login(): void
    {
        $this->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt(['username' => $this->username, 'password' => $this->password])) {
            $this->reset('password');
            $this->addError('username', 'Username atau password salah.');
            return;
        }

        session()->regenerate();

        $this->redirect(route('dashboard'), navigate: true);
    }
};
?>

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl flex rounded-2xl overflow-hidden shadow-lg bg-white">

        {{-- ===================== --}}
        {{-- PANEL KIRI (Branding) --}}
        {{-- ===================== --}}
        <div class="hidden md:flex md:w-5/12 bg-gray-100 flex-col items-center justify-center gap-6 px-10 py-12">

            {{-- Ikon cangkir kopi --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-24 h-24 text-gray-500"
                 viewBox="0 0 64 64" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M22 6 C22 4, 25 2, 25 6 C25 10, 28 8, 28 12"/>
                <path d="M30 4 C30 2, 33 0, 33 4 C33 8, 36 6, 36 10"/>
                <path d="M10 20 Q10 44 32 44 Q54 44 54 20 Z"/>
                <path d="M54 26 Q62 26 62 33 Q62 40 54 40"/>
                <line x1="6" y1="48" x2="58" y2="48"/>
                <path d="M6 48 Q10 54 32 54 Q54 54 58 48"/>
            </svg>

            {{-- Nama & tagline --}}
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Singgah Ngopi</h1>
                <div class="flex items-center gap-3 mt-2">
                    <div class="flex-1 h-px bg-gray-300"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                    </svg>
                    <div class="flex-1 h-px bg-gray-300"></div>
                </div>
                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Sistem POS untuk<br>usaha UMKM yang praktis dan efisien.
                </p>
            </div>

            {{-- Ilustrasi perangkat POS --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-48 h-32 text-gray-400"
                 viewBox="0 0 200 130" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <rect x="20" y="10" width="80" height="90" rx="6"/>
                <rect x="30" y="20" width="20" height="16" rx="3"/>
                <rect x="54" y="20" width="20" height="16" rx="3"/>
                <rect x="78" y="20" width="14" height="16" rx="3"/>
                <rect x="30" y="40" width="20" height="16" rx="3"/>
                <rect x="54" y="40" width="20" height="16" rx="3"/>
                <rect x="78" y="40" width="14" height="16" rx="3"/>
                <rect x="30" y="60" width="20" height="16" rx="3"/>
                <rect x="54" y="60" width="20" height="16" rx="3"/>
                <rect x="78" y="60" width="14" height="16" rx="3"/>
                <line x1="60" y1="100" x2="60" y2="115"/>
                <line x1="45" y1="115" x2="75" y2="115"/>
                <rect x="115" y="50" width="40" height="55" rx="4"/>
                <rect x="122" y="42" width="26" height="12" rx="3"/>
                <rect x="126" y="90" width="18" height="28" rx="1"/>
                <line x1="129" y1="96" x2="141" y2="96"/>
                <line x1="129" y1="101" x2="141" y2="101"/>
                <line x1="129" y1="106" x2="138" y2="106"/>
                <path d="M168 70 L162 110 L178 110 Z" stroke-linejoin="round"/>
                <ellipse cx="170" cy="70" rx="8" ry="3"/>
                <line x1="163" y1="86" x2="177" y2="86"/>
            </svg>
        </div>

        {{-- ========================= --}}
        {{-- PANEL KANAN (Form Login)  --}}
        {{-- ========================= --}}
        <div class="w-full md:w-7/12 flex flex-col items-center justify-center px-8 py-12 bg-white">

            {{-- Avatar placeholder --}}
            <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-10 h-10 text-gray-400"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-1">Welcome Back!</h2>
            <p class="text-sm text-gray-500 mb-8">Silakan masuk untuk melanjutkan</p>

            {{-- Form — wire:submit tanpa .prevent karena Livewire 4 sudah menanganinya --}}
            <form wire:submit="login" class="w-full space-y-5">

                {{-- Field Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Username
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="username"
                            wire:model="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            class="w-full pl-10 pr-4 py-3 text-sm text-gray-800 bg-white border rounded-lg
                                   placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-transparent
                                   transition duration-150
                                   {{ $errors->has('username') ? 'border-red-400' : 'border-gray-300' }}"
                        />
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Field Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <input
                            id="password"
                            wire:model="password"
                            :type="show ? 'text' : 'password'"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="w-full pl-10 pr-11 py-3 text-sm text-gray-800 bg-white border rounded-lg
                                   placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-transparent
                                   transition duration-150
                                   {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }}"
                        />
                        {{-- Toggle show/hide password via Alpine.js --}}
                        <button
                            type="button"
                            @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 transition"
                            :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                        >
                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Login dengan loading state bawaan Livewire 4 --}}
                <button
                    type="submit"
                    class="w-full py-3 text-sm font-semibold text-white bg-gray-500 rounded-lg
                           hover:bg-gray-600 active:bg-gray-700
                           focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400
                           transition duration-150
                           data-loading:opacity-60 data-loading:cursor-not-allowed"
                >
                    <span wire:loading.remove wire:target="login">Login</span>
                    <span wire:loading wire:target="login" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </span>
                </button>

            </form>
        </div>

    </div>
</div>