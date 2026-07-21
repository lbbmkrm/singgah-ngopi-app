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

<div class="min-h-screen bg-background flex items-center justify-center p-4">
    <div class="w-full max-w-4xl flex rounded-3xl overflow-hidden shadow-xl bg-surface">

        {{-- ===================== --}}
        {{-- PANEL KIRI (Branding) --}}
        {{-- ===================== --}}
        <div class="hidden md:flex md:w-5/12 bg-primary flex-col items-center justify-center gap-8 px-10 py-12 text-surface">

            {{-- Logo --}}
            <img src="{{ asset('images/singgah-ngopi-logo.png') }}" 
                 alt="Logo Singgah Ngopi" 
                 class="w-40 h-40 object-contain drop-shadow-lg">

            {{-- Nama & Tagline --}}
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight">Singgah Ngopi</h1>
                
                <div class="flex items-center gap-3 mt-4">
                    <div class="flex-1 h-px bg-accent/30"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                    </svg>
                    <div class="flex-1 h-px bg-accent/30"></div>
                </div>

                <p class="text-sm text-surface/70 mt-4 leading-relaxed">
                    Sistem POS untuk<br>usaha UMKM yang praktis dan efisien.
                </p>
            </div>

            {{-- Ilustrasi POS --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-48 h-32 text-surface/40"
                 viewBox="0 0 200 130" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <!-- SVG content tetap sama -->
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
        <div class="w-full md:w-7/12 flex flex-col items-center justify-center px-8 py-12 bg-surface">

            {{-- Avatar --}}
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-10 h-10 text-primary"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
            </div>

            <h2 class="text-3xl font-bold text-text-dark mb-1">Selamat Datang Kembali</h2>
            <p class="text-text-muted mb-8">Masuk untuk mengelola kedai Anda</p>

            <form wire:submit="login" class="w-full max-w-sm space-y-6">

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-text-dark mb-1.5">
                        Username
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-text-muted" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="username"
                            wire:model="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            class="w-full pl-11 pr-4 py-3.5 bg-background border border-transparent focus:border-accent rounded-2xl text-text-dark placeholder:text-text-muted focus:outline-none transition-all"
                        />
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-text-dark mb-1.5">
                        Password
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                            class="w-full pl-11 pr-12 py-3.5 bg-background border border-transparent focus:border-accent rounded-2xl text-text-dark placeholder:text-text-muted focus:outline-none transition-all"
                        />
                        <button
                            type="button"
                            @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-text-muted hover:text-accent transition-colors"
                        >
                            <!-- Toggle SVG tetap sama -->
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Button Login --}}
                <button
                    type="submit"
                    class="w-full py-4 text-base font-semibold text-surface bg-primary hover:bg-primary-dark active:bg-primary-dark rounded-2xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent/50 data-loading:opacity-75 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-surface" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </span>
                </button>

            </form>
        </div>

    </div>
</div>