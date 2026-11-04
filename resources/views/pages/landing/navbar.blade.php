<nav
    x-data="{ scrolled: false, mobileOpen: false, navbarVisible: true, lastScrollY: 0 }"
    @scroll.window="
        scrolled = window.scrollY > 50;
        navbarVisible = window.scrollY <= 50 || window.scrollY < lastScrollY;
        lastScrollY = window.scrollY;
    "
    :class="scrolled
        ? 'bg-surface/80 backdrop-blur-md shadow-sm py-3'
        : 'bg-transparent py-4'"
    :style="navbarVisible ? 'transform: translateY(0)' : 'transform: translateY(-100%)'"
    class="fixed top-0 left-0 z-50 w-full px-5 transition-all duration-300 sm:px-6"
    style="transform: translateY(0)"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between">
        <!-- Logo -->
        <a href="/" class="decoration-none flex items-center gap-3">
            @if ($profile && $profile->logo)
                <img
                    src="{{ Storage::url($profile->logo) }}"
                    alt="Logo {{ $profile->shop_name }}"
                    class="h-10 w-auto object-contain sm:h-12"
                />
            @elseif (file_exists(public_path('images/singgah-ngopi-logo-monokrom.png')))
                <img
                    :src="scrolled ? '{{ asset('images/singgah-ngopi-logo.png') }}' : '{{ asset('images/singgah-ngopi-logo-monokrom.png') }}'"
                    alt="Singgah Ngopi"
                    class="h-10 w-auto object-contain transition-all duration-300 sm:h-12"
                />
            @else
                <span
                    :class="scrolled ? 'text-primary' : 'text-white'"
                    class="font-serif text-2xl font-bold tracking-tight transition-colors duration-300 sm:text-3xl"
                >
                    @php
                        $shopName = strtoupper($profile->shop_name ?? 'Singgah Ngopi');
                        $words = explode(' ', $shopName, 2);
                    @endphp
                    @if (count($words) > 1)
                        {{ $words[0] }}<span
                         class="text-accent">{{ $words[1] }}</span>
                    @else
                        {{ $shopName }}
                    @endif
                </span>
            @endif
        </a>

        <!-- Desktop Navigation -->
        <div
            :class="scrolled ? 'text-primary-light' : 'text-white'"
            class="hidden items-center space-x-8 transition-colors duration-300 md:flex lg:space-x-10"
        >
            <a
                href="#home"
                class="hover:text-accent text-sm font-bold tracking-widest uppercase transition-colors"
                >Beranda</a
            >
            <a
                href="#menu"
                class="hover:text-accent text-sm font-bold tracking-widest uppercase transition-colors"
                >Daftar Menu</a
            >
            <a
                href="#about"
                class="hover:text-accent text-sm font-bold tracking-widest uppercase transition-colors"
                >Cerita Kami</a
            >
            <a
                href="#contact"
                class="hover:text-accent text-sm font-bold tracking-widest uppercase transition-colors"
                >Kontak</a
            >
            <a
                href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                class="bg-accent hover:bg-accent/90 rounded-full px-5 py-2.5 text-sm font-bold text-white shadow-sm transition"
            >
                {{ auth()->check() ? 'Ke Dashboard' : 'Masuk' }}
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button
            @click="mobileOpen = true"
            :class="scrolled ? 'text-primary' : 'text-white'"
            class="hover:text-accent cursor-pointer border-none bg-transparent transition-colors md:hidden"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- Mobile Menu Overlay Modal --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click="mobileOpen = false"
        class="bg-primary-dark/60 fixed inset-0 z-100 flex items-center justify-center backdrop-blur-lg md:hidden"
    >
        <div
            @click.stop
            class="relative mx-4 flex w-full max-w-md flex-col items-center bg-transparent p-8"
        >
            <!-- Close Button -->
            <button
                @click="mobileOpen = false"
                class="hover:text-accent absolute top-6 right-6 cursor-pointer border-none bg-transparent text-2xl text-white transition-colors"
            >
                ✕
            </button>
            <nav
                class="flex flex-col space-y-8 text-center font-serif text-3xl font-bold font-medium text-white"
            >
                <a
                    href="#home"
                    @click="mobileOpen = false"
                    class="hover:text-accent transition-colors"
                    >Beranda</a
                >
                <a
                    href="#menu"
                    @click="mobileOpen = false"
                    class="hover:text-accent transition-colors"
                    >Daftar Menu</a
                >
                <a
                    href="#about"
                    @click="mobileOpen = false"
                    class="hover:text-accent transition-colors"
                    >Cerita Kami</a
                >
                <a
                    href="#contact"
                    @click="mobileOpen = false"
                    class="hover:text-accent transition-colors"
                    >Kontak</a
                >
                <a
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                    class="bg-accent hover:bg-accent/90 rounded-full px-8 py-3 text-xl text-white transition"
                >
                    {{ auth()->check() ? 'Ke Dashboard' : 'Masuk' }}
                </a>
            </nav>
        </div>
    </div>
</nav>
