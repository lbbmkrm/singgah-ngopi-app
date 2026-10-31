<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
        rel="icon"
        href="{{ asset('images/singgah-ngopi-logo.png') }}"
        type="image/png"
    />
    <title>{{ $title ?? 'Singgah Ngopi' }} — Singgah Ngopi</title>

    @vite (['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
</head>

<body
    class="bg-background text-text-dark"
    x-data="{
        sidebarCollapsed: localStorage.getItem('sidebar-collapsed') === 'true',
        mobileOpen: false,
    }"
    x-init="
        $watch('sidebarCollapsed', (value) =>
            localStorage.setItem('sidebar-collapsed', value),
        );
        document.addEventListener(
            'livewire:navigated',
            () => (mobileOpen = false),
        );
    "
    @keydown.escape.window="mobileOpen = false"
>
    <div class="flex h-screen overflow-hidden">
        {{-- ===================== OVERLAY (mobile only) ===================== --}}
        <div
            x-show="mobileOpen"
            x-transition.opacity
            @click="mobileOpen = false"
            class="fixed inset-0 z-30 bg-black/50 md:hidden"
            style="display: none"
        ></div>

        {{-- ===================== SIDEBAR ===================== --}}
        <aside
            :class="[
                mobileOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarCollapsed ? 'md:w-20' : 'md:w-64',
            ]"
            class="bg-surface border-border fixed inset-y-0 left-0 z-40 flex w-72 flex-shrink-0 -translate-x-full flex-col border-r transition-all duration-300 ease-in-out md:static md:translate-x-0"
        >
            {{-- Logo Header --}}
            <div
                class="border-border flex h-16 flex-shrink-0 items-center justify-between gap-3 overflow-hidden border-b px-5"
            >
                @php
                $profile = \App\Models\ShopProfile::first();
            @endphp

                <div class="flex items-center gap-3 overflow-hidden">
                    @if ($profile && $profile->logo)
                        <img
                            src="{{ Storage::url($profile->logo) }}"
                            alt="Logo"
                            class="h-8 w-8 flex-shrink-0 rounded-lg object-cover"
                        />
                    @else
                        <img
                            src="{{ asset('images/singgah-ngopi-logo-monokrom.png') }}"
                            alt="Logo"
                            class="h-8 w-8 flex-shrink-0 rounded-lg object-cover"
                        />
                    @endif

                    <span
                        x-show="!sidebarCollapsed || mobileOpen"
                        x-transition
                        class="text-primary text-xl font-semibold tracking-tight whitespace-nowrap"
                    >
                        {{ $profile->shop_name ?? 'Singgah Ngopi' }}
                    </span>
                </div>

                {{-- Close button (mobile only) --}}
                <button
                    @click="mobileOpen = false"
                    class="text-text-muted hover:text-text-dark -mr-2 flex-shrink-0 p-2 md:hidden"
                >
                    <x-dynamic-component component="lucide-x" class="h-5 w-5" />
                </button>
            </div>

            {{-- Navigation Menu --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-6">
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
                    <a
                        href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all
                              {{ request()->routeIs($item['route'])
                                  ? 'bg-primary text-surface shadow-sm'
                                  : 'text-text-muted hover:bg-background hover:text-text-dark' }}"
                    >
                        <x-dynamic-component
                            :component="'lucide-' . $item['icon']"
                            class="h-5 w-5 flex-shrink-0"
                        />
                        <span
                            x-show="!sidebarCollapsed || mobileOpen"
                            x-transition
                            class="whitespace-nowrap"
                        >
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endforeach

                {{-- Link ke Landing Page --}}
                <div class="border-border mt-6 border-t pt-6">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="text-text-muted hover:bg-background hover:text-text-dark flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition-all"
                    >
                        <x-dynamic-component
                            component="lucide-external-link"
                            class="h-5 w-5 flex-shrink-0"
                        />
                        <span
                            x-show="!sidebarCollapsed || mobileOpen"
                            x-transition
                            class="whitespace-nowrap"
                            >Lihat Landing Page</span
                        >
                    </a>
                </div>
            </nav>

            {{-- Sidebar Footer (Toggle, desktop only) --}}
            <div
                class="border-border hidden flex-shrink-0 border-t p-4 md:block"
            >
                <button
                    @click="sidebarCollapsed = !sidebarCollapsed"
                    class="text-text-muted hover:bg-background hover:text-text-dark flex w-full items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-sm transition-all"
                >
                    <svg
                        :class="sidebarCollapsed ? 'rotate-180' : ''"
                        class="h-4 w-4 transition-transform"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    <span x-show="!sidebarCollapsed" x-transition
                        >Tutup Sidebar</span
                    >
                </button>
            </div>
        </aside>

        {{-- ===================== MAIN CONTENT AREA ===================== --}}
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            {{-- Header --}}
            <header
                class="bg-surface border-border flex h-16 flex-shrink-0 items-center justify-between border-b px-4 md:px-8"
            >
                <div class="flex min-w-0 items-center gap-3">
                    {{-- Hamburger (mobile only) --}}
                    <button
                        @click="mobileOpen = true"
                        class="text-text-dark hover:text-primary -ml-2 flex-shrink-0 p-2 md:hidden"
                    >
                        <x-dynamic-component
                            component="lucide-menu"
                            class="h-6 w-6"
                        />
                    </button>
                    <h1
                        class="text-text-dark truncate text-lg font-semibold md:text-xl"
                    >
                        {{ $title ?? 'Dashboard' }}
                    </h1>
                </div>

                <div class="flex flex-shrink-0 items-center gap-3 md:gap-6">
                    <span class="text-text-muted hidden text-sm sm:inline">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="text-text-muted hover:text-danger text-sm transition-colors"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 overflow-y-auto p-4 md:p-8">{{ $slot }}</main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
