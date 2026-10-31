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

<div class="bg-background flex min-h-screen items-center justify-center p-4">
    <div
        class="bg-surface flex w-full max-w-4xl overflow-hidden rounded-2xl shadow-xl md:rounded-3xl"
    >
        {{-- ===================== --}}
        {{-- PANEL KIRI (Branding) --}}
        {{-- ===================== --}}
        <div
            class="bg-primary text-surface hidden flex-col items-center justify-center gap-8 px-10 py-12 md:flex md:w-5/12"
        >
            {{-- Logo --}}
            <img
                src="{{ asset('images/singgah-ngopi-logo.png') }}"
                alt="Logo Singgah Ngopi"
                class="h-40 w-40 object-contain drop-shadow-lg"
            />

            {{-- Nama & Tagline --}}
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight">Singgah Ngopi</h1>

                <div class="mt-4 flex items-center gap-3">
                    <div class="bg-accent/30 h-px flex-1"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-accent h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                    </svg>
                    <div class="bg-accent/30 h-px flex-1"></div>
                </div>

                <p class="text-surface/70 mt-4 text-sm leading-relaxed">Sistem POS untuk<br />usaha UMKM yang praktis dan efisien.</p>
            </div>

            {{-- Ilustrasi POS --}}
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="text-surface/40 h-32 w-48"
                viewBox="0 0 200 130"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <rect x="20" y="10" width="80" height="90" rx="6" />
                <rect x="30" y="20" width="20" height="16" rx="3" />
                <rect x="54" y="20" width="20" height="16" rx="3" />
                <rect x="78" y="20" width="14" height="16" rx="3" />
                <rect x="30" y="40" width="20" height="16" rx="3" />
                <rect x="54" y="40" width="20" height="16" rx="3" />
                <rect x="78" y="40" width="14" height="16" rx="3" />
                <rect x="30" y="60" width="20" height="16" rx="3" />
                <rect x="54" y="60" width="20" height="16" rx="3" />
                <rect x="78" y="60" width="14" height="16" rx="3" />
                <line x1="60" y1="100" x2="60" y2="115" />
                <line x1="45" y1="115" x2="75" y2="115" />
                <rect x="115" y="50" width="40" height="55" rx="4" />
                <rect x="122" y="42" width="26" height="12" rx="3" />
                <rect x="126" y="90" width="18" height="28" rx="1" />
                <line x1="129" y1="96" x2="141" y2="96" />
                <line x1="129" y1="101" x2="141" y2="101" />
                <line x1="129" y1="106" x2="138" y2="106" />
                <path d="M168 70 L162 110 L178 110 Z" stroke-linejoin="round" />
                <ellipse cx="170" cy="70" rx="8" ry="3" />
                <line x1="163" y1="86" x2="177" y2="86" />
            </svg>
        </div>

        {{-- ========================= --}}
        {{-- PANEL KANAN (Form Login)  --}}
        {{-- ========================= --}}
        <div
            class="bg-surface flex w-full flex-col items-center justify-center px-6 py-8 sm:px-8 sm:py-12 md:w-7/12"
        >
            {{-- Logo (mobile) / Divider Beraksen (desktop) --}}
            <div class="mb-5 md:mb-6">
                {{-- Mobile: tampilkan logo toko --}}
                <img
                    src="{{ asset('images/singgah-ngopi-logo.png') }}"
                    alt="Logo Singgah Ngopi"
                    class="mx-auto h-16 w-16 object-contain drop-shadow-md md:hidden"
                />

                {{-- Desktop: divider beraksen, echo elemen di panel kiri --}}
                <div class="hidden w-24 items-center gap-3 md:flex">
                    <div class="bg-accent/30 h-px flex-1"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-accent h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                    </svg>
                    <div class="bg-accent/30 h-px flex-1"></div>
                </div>
            </div>

            <h2
                class="text-text-dark mb-1 text-center text-2xl font-bold md:text-3xl"
            >
                Selamat Datang Kembali
            </h2>
            <p class="text-text-muted mb-6 text-center text-sm md:mb-8 md:text-base">Masuk untuk mengelola kedai Anda</p>

            <form
                wire:submit="login"
                class="w-full max-w-sm space-y-5 md:space-y-6"
            >
                {{-- Username --}}
                <div>
                    <label
                        for="username"
                        class="text-text-dark mb-1.5 block text-sm font-medium"
                    >
                        Username
                    </label>
                    <div class="relative">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"
                        >
                            <x-lucide-user class="text-text-muted h-5 w-5" />
                        </div>
                        <input
                            type="text"
                            id="username"
                            wire:model="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            class="bg-background focus:border-accent text-text-dark placeholder:text-text-muted w-full rounded-2xl border border-transparent py-3.5 pr-4 pl-11 transition-all focus:outline-none"
                        />
                    </div>
                    @error ('username')
                        <p class="text-danger mt-1.5 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label
                        for="password"
                        class="text-text-dark mb-1.5 block text-sm font-medium"
                    >
                        Password
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"
                        >
                            <x-lucide-lock class="text-text-muted h-5 w-5" />
                        </div>
                        <input
                            id="password"
                            wire:model="password"
                            :type="show ? 'text' : 'password'"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="bg-background focus:border-accent text-text-dark placeholder:text-text-muted w-full rounded-2xl border border-transparent py-3.5 pr-12 pl-11 transition-all focus:outline-none"
                        />
                        <button
                            type="button"
                            @click="show = !show"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="text-text-muted hover:text-accent absolute inset-y-0 right-0 flex items-center pr-4 transition-colors"
                        >
                            <x-lucide-eye x-show="!show" class="h-5 w-5" />
                            <x-lucide-eye-off
                                x-show="show"
                                x-cloak
                                class="h-5 w-5"
                            />
                        </button>
                    </div>
                    @error ('password')
                        <p class="text-danger mt-1.5 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Button Login --}}
                <button
                    type="submit"
                    class="text-surface bg-primary hover:bg-primary-dark active:bg-primary-dark focus:ring-accent/50 w-full cursor-pointer rounded-2xl py-3.5 text-base font-semibold transition-all duration-200 focus:ring-2 focus:ring-offset-2 focus:outline-none data-loading:opacity-75 md:py-4"
                >
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span
                        wire:loading
                        wire:target="login"
                        class="flex items-center justify-center gap-2"
                    >
                        <x-lucide-loader-2 class="h-5 w-5 animate-spin" />
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>
