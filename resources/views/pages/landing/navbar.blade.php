<nav
    x-data="{ scrolled: false, mobileOpen: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
    :class="scrolled ? 'bg-surface/80 backdrop-blur-md shadow-sm py-3' : 'bg-transparent py-4'"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-300 px-5 sm:px-6"
>
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 decoration-none">
            @if($profile && $profile->logo)
                <img src="{{ Storage::url($profile->logo) }}" alt="Logo {{ $profile->shop_name }}" class="h-10 sm:h-12 w-auto object-contain">
            @elseif(file_exists(public_path('images/singgah-ngopi-logo-monokrom.png')))
                <img :src="scrolled ? '{{ asset('images/singgah-ngopi-logo.png') }}' : '{{ asset('images/singgah-ngopi-logo-monokrom.png') }}'" 
                     alt="Singgah Ngopi" class="h-10 sm:h-12 w-auto object-contain transition-all duration-300">
            @else
                <span :class="scrolled ? 'text-primary' : 'text-white'" class="text-2xl sm:text-3xl font-serif font-bold tracking-tight transition-colors duration-300">
                    @php
                        $shopName = strtoupper($profile->shop_name ?? 'Singgah Ngopi');
                        $words = explode(' ', $shopName, 2);
                    @endphp
                    @if(count($words) > 1)
                        {{ $words[0] }}<span class="text-accent">{{ $words[1] }}</span>
                    @else
                        {{ $shopName }}
                    @endif
                </span>
            @endif
        </a>

        <!-- Desktop Navigation -->
        <div :class="scrolled ? 'text-primary-light' : 'text-white'"
             class="hidden md:flex space-x-8 lg:space-x-10 items-center transition-colors duration-300">
            <a href="#home" class="hover:text-accent font-bold text-sm uppercase tracking-widest transition-colors">Beranda</a>
            <a href="#menu" class="hover:text-accent font-bold text-sm uppercase tracking-widest transition-colors">Daftar Menu</a>
            <a href="#about" class="hover:text-accent font-bold text-sm uppercase tracking-widest transition-colors">Cerita Kami</a>
            <a href="#contact" class="hover:text-accent font-bold text-sm uppercase tracking-widest transition-colors">Kontak</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="rounded-full bg-accent px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-accent/90">
                {{ auth()->check() ? 'Ke Dashboard' : 'Masuk' }}
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button @click="mobileOpen = true"
                :class="scrolled ? 'text-primary' : 'text-white'"
                class="md:hidden hover:text-accent transition-colors cursor-pointer bg-transparent border-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- Mobile Menu Overlay Modal --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click="mobileOpen = false"
         class="fixed inset-0 z-100 bg-primary-dark/60 backdrop-blur-lg flex items-center justify-center md:hidden">
        <div @click.stop class="bg-transparent w-full max-w-md mx-4 p-8 relative flex flex-col items-center">
            <!-- Close Button -->
            <button @click="mobileOpen = false" class="absolute top-6 right-6 text-white hover:text-accent transition-colors bg-transparent border-none text-2xl cursor-pointer">
                ✕
            </button>
            <nav class="flex flex-col space-y-8 text-center text-white text-3xl font-medium font-serif font-bold">
                <a href="#home" @click="mobileOpen = false" class="hover:text-accent transition-colors">Beranda</a>
                <a href="#menu" @click="mobileOpen = false" class="hover:text-accent transition-colors">Daftar Menu</a>
                <a href="#about" @click="mobileOpen = false" class="hover:text-accent transition-colors">Cerita Kami</a>
                <a href="#contact" @click="mobileOpen = false" class="hover:text-accent transition-colors">Kontak</a>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="rounded-full bg-accent px-8 py-3 text-xl text-white transition hover:bg-accent/90">
                    {{ auth()->check() ? 'Ke Dashboard' : 'Masuk' }}
                </a>
            </nav>
        </div>
    </div>
</nav>
