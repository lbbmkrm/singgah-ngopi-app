<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/singgah-ngopi-logo.png') }}" type="image/png">
    <title>{{ $title ?? 'Singgah Ngopi' }} — Singgah Ngopi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
</head>

<body class="bg-background text-text-dark"
      x-data="{
          sidebarCollapsed: localStorage.getItem('sidebar-collapsed') === 'true',
          mobileOpen: false
      }"
      x-init="
          $watch('sidebarCollapsed', value => localStorage.setItem('sidebar-collapsed', value));
          document.addEventListener('livewire:navigated', () => mobileOpen = false);
      "
      @keydown.escape.window="mobileOpen = false">

<div class="flex h-screen overflow-hidden">

    {{-- ===================== OVERLAY (mobile only) ===================== --}}
    <div x-show="mobileOpen"
         x-transition.opacity
         @click="mobileOpen = false"
         class="fixed inset-0 bg-black/50 z-30 md:hidden"
         style="display: none;"></div>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside
        :class="[
                mobileOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarCollapsed ? 'md:w-20' : 'md:w-64'
            ]"
        class="fixed md:static inset-y-0 left-0 z-40 w-72
                   bg-surface border-r border-border flex flex-col flex-shrink-0
                   transition-all duration-300 ease-in-out
                   -translate-x-full md:translate-x-0"
    >
        {{-- Logo Header --}}
        <div class="h-16 flex items-center justify-between gap-3 px-5 border-b border-border overflow-hidden flex-shrink-0">
            @php
                $profile = \App\Models\ShopProfile::first();
            @endphp

            <div class="flex items-center gap-3 overflow-hidden">
                @if($profile && $profile->logo)
                    <img src="{{ Storage::url($profile->logo) }}"
                         alt="Logo"
                         class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                @else
                    <img src="{{ asset('images/singgah-ngopi-logo-monokrom.png') }}"
                         alt="Logo"
                         class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                @endif

                <span x-show="!sidebarCollapsed || mobileOpen"
                      x-transition
                      class="font-semibold text-xl tracking-tight whitespace-nowrap text-primary">
                        {{ $profile->shop_name ?? 'Singgah Ngopi' }}
                    </span>
            </div>

            {{-- Close button (mobile only) --}}
            <button @click="mobileOpen = false"
                    class="md:hidden p-2 -mr-2 text-text-muted hover:text-text-dark flex-shrink-0">
                <x-dynamic-component component="lucide-x" class="w-5 h-5" />
            </button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
            @php
                $menu = [
                    ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
                    ['route' => 'category', 'label' => 'Kategori', 'icon' => 'tags'],
                    ['route' => 'product', 'label' => 'Kelola Produk', 'icon' => 'coffee'],
                    ['route' => 'ingredient', 'label' => 'Bahan Baku', 'icon' => 'package-2'],
                    ['route' => 'recipe', 'label' => 'Kelola Resep', 'icon' => 'scroll'],
                    ['route' => 'cashier', 'label' => 'Transaksi Kasir', 'icon' => 'shopping-cart'],
                    ['route' => 'history', 'label' => 'Riwayat Transaksi', 'icon' => 'history'],
                    ['route' => 'report', 'label' => 'Laporan Penjualan', 'icon' => 'line-chart'],
                    ['route' => 'shop-profile', 'label' => 'Pengaturan Toko', 'icon' => 'settings'],
                ];
            @endphp

            @foreach ($menu as $item)
                <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                   wire:navigate
                   @click="mobileOpen = false"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all
                              {{ request()->routeIs($item['route'])
                                  ? 'bg-primary text-surface shadow-sm'
                                  : 'text-text-muted hover:bg-background hover:text-text-dark' }}">
                    <x-dynamic-component :component="'lucide-' . $item['icon']" class="w-5 h-5 flex-shrink-0" />
                    <span x-show="!sidebarCollapsed || mobileOpen" x-transition class="whitespace-nowrap">
                            {{ $item['label'] }}
                        </span>
                </a>
            @endforeach

            {{-- Link ke Landing Page --}}
            <div class="pt-6 mt-6 border-t border-border">
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-text-muted hover:bg-background hover:text-text-dark transition-all">
                    <x-dynamic-component component="lucide-external-link" class="w-5 h-5 flex-shrink-0" />
                    <span x-show="!sidebarCollapsed || mobileOpen" x-transition class="whitespace-nowrap">Lihat Landing Page</span>
                </a>
            </div>
        </nav>

        {{-- Sidebar Footer (Toggle, desktop only) --}}
        <div class="hidden md:block border-t border-border p-4 flex-shrink-0">
            <button
                @click="sidebarCollapsed = !sidebarCollapsed"
                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl text-text-muted hover:bg-background hover:text-text-dark transition-all text-sm">
                <svg :class="sidebarCollapsed ? 'rotate-180' : ''"
                     class="w-4 h-4 transition-transform"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                <span x-show="!sidebarCollapsed" x-transition>Tutup Sidebar</span>
            </button>
        </div>
    </aside>

    {{-- ===================== MAIN CONTENT AREA ===================== --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        {{-- Header --}}
        <header class="h-16 bg-surface border-b border-border flex items-center justify-between px-4 md:px-8 flex-shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                {{-- Hamburger (mobile only) --}}
                <button @click="mobileOpen = true"
                        class="md:hidden p-2 -ml-2 text-text-dark hover:text-primary flex-shrink-0">
                    <x-dynamic-component component="lucide-menu" class="w-6 h-6" />
                </button>
                <h1 class="text-lg md:text-xl font-semibold text-text-dark truncate">
                    {{ $title ?? 'Dashboard' }}
                </h1>
            </div>

            <div class="flex items-center gap-3 md:gap-6 flex-shrink-0">
                    <span class="hidden sm:inline text-sm text-text-muted">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm text-text-muted hover:text-danger transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 overflow-y-auto p-4 md:p-8">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>
