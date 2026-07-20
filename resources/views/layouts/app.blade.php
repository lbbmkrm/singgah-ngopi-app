{{-- resources/views/components/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Singgah Ngopi' }} - Singgah Ngopi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
</head>
<body class="bg-gray-50" x-data="{ sidebarCollapsed: localStorage.getItem('sidebar-collapsed') === 'true' }"
      x-init="$watch('sidebarCollapsed', value => localStorage.setItem('sidebar-collapsed', value))">

    <div class="flex h-screen overflow-hidden">

        {{-- ===================== SIDEBAR ===================== --}}
        <aside
            :class="sidebarCollapsed ? 'w-20' : 'w-64'"
            class="bg-white border-r border-gray-200 flex flex-col transition-all duration-200 flex-shrink-0"
        >
            {{-- Logo --}}
            <div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100 overflow-hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-700 flex-shrink-0"
                     viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 20 Q10 44 32 44 Q54 44 54 20 Z"/>
                    <path d="M54 26 Q62 26 62 33 Q62 40 54 40"/>
                    <line x1="6" y1="48" x2="58" y2="48"/>
                </svg>
                <span x-show="!sidebarCollapsed" x-transition class="font-semibold text-gray-800 whitespace-nowrap">
                    Singgah Ngopi
                </span>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @php
                    $menu = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                        ['route' => 'product', 'label' => 'Kelola Produk', 'icon' => 'box'],
                        ['route' => 'ingredient', 'label' => 'Bahan Baku', 'icon' => 'layers'],
                        ['route' => 'recipe', 'label' => 'Kelola Resep', 'icon' => 'clipboard'],
                        ['route' => 'cashier', 'label' => 'Transaksi Kasir', 'icon' => 'cart'],
                        ['route' => 'history', 'label' => 'Riwayat Transaksi', 'icon' => 'clock'],
                        ['route' => 'report', 'label' => 'Laporan Penjualan', 'icon' => 'chart'],
                        ['route' => 'shop-profile', 'label' => 'Shop Profile', 'icon' => 'globe'],
                    ];
                @endphp

                @foreach ($menu as $item)
                    <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                       wire:navigate
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($item['route']) ? 'bg-gray-900 text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                    >
                        <x-dynamic-component :component="'icons.' . $item['icon']" class="w-5 h-5 flex-shrink-0" />
                        <span x-show="!sidebarCollapsed" x-transition class="whitespace-nowrap">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Toggle collapse --}}
            <div class="border-t border-gray-100 p-3">
                <button @click="sidebarCollapsed = !sidebarCollapsed"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-100 text-sm">
                    <svg :class="sidebarCollapsed ? 'rotate-180' : ''" class="w-4 h-4 transition-transform"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    <span x-show="!sidebarCollapsed" x-transition>Tutup</span>
                </button>
            </div>
        </aside>

        {{-- ===================== MAIN AREA ===================== --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- Header --}}
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 flex-shrink-0">
                <h1 class="text-lg font-semibold text-gray-900">{{ $title ?? 'Dashboard' }}</h1>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500">{{ auth()->user()->name ?? '' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-red-600 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
