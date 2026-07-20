@php
    $instagramUser = ltrim($profile?->instagram ?? '', '@');
    $tiktokUser = ltrim($profile?->tiktok ?? '', '@');
    $whatsappRaw = $profile?->whatsapp ?? '';
    $whatsappClean = preg_replace('/\D/', '', $whatsappRaw);
    $shopNameUpper = strtoupper($profile?->shop_name ?? 'Singgah Ngopi');
@endphp

<footer class="relative bg-primary-dark text-white pt-20 pb-10 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 mb-20">

            {{-- Brand Column --}}
            <div class="lg:col-span-2 space-y-8">
                <div class="text-3xl font-serif font-bold tracking-tight">
                    @php
                        $words = explode(' ', $shopNameUpper, 2);
                    @endphp
                    @if(count($words) > 1)
                        {{ $words[0] }}<span class="text-accent">{{ $words[1] }}</span>
                    @else
                        {{ $shopNameUpper }}
                    @endif
                </div>
                <p class="text-white/50 max-w-sm leading-relaxed text-lg italic font-light">
                    "Karena kopi bukan sekadar rasa, tapi cerita tentang dedikasi dan kehangatan di setiap seduhan."
                </p>
                <div class="flex gap-4">
                    @if($instagramUser)
                        <a href="https://instagram.com/{{ $instagramUser }}" target="_blank" rel="noopener noreferrer"
                           class="w-12 h-12 border border-white/10 flex items-center justify-center hover:bg-accent hover:text-primary transition-all duration-500 group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                            </svg>
                        </a>
                    @endif
                    @if($tiktokUser)
                        <a href="https://tiktok.com/@{{ $tiktokUser }}" target="_blank" rel="noopener noreferrer"
                           class="w-12 h-12 border border-white/10 flex items-center justify-center hover:bg-accent hover:text-primary transition-all duration-500 group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0115.54 3h-3.09v12.4a2.592 2.592 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 004.3 1.38V7.3s-1.88.09-3.24-1.48z"/>
                            </svg>
                        </a>
                    @endif
                    @if($whatsappClean)
                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener noreferrer"
                           class="w-12 h-12 border border-white/10 flex items-center justify-center hover:bg-accent hover:text-primary transition-all duration-500 group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Navigation Column --}}
            <div class="space-y-8">
                <h4 class="text-accent uppercase font-bold tracking-[0.3em] text-xs">Navigasi</h4>
                <nav class="flex flex-col space-y-4 font-bold uppercase tracking-widest text-xs">
                    <a href="#home" class="text-white/60 hover:text-accent transition-colors duration-300 w-fit">Beranda</a>
                    <a href="#menu" class="text-white/60 hover:text-accent transition-colors duration-300 w-fit">Daftar Menu</a>
                    <a href="#about" class="text-white/60 hover:text-accent transition-colors duration-300 w-fit">Cerita Kami</a>
                    <a href="#contact" class="text-white/60 hover:text-accent transition-colors duration-300 w-fit">Kontak</a>
                </nav>
            </div>

            {{-- Newsletter Column (Decorative, non-functional) --}}
            <div class="space-y-8" x-data="{ email: '', status: 'idle' }">
                <h4 class="text-accent uppercase font-bold tracking-[0.3em] text-xs">Langganan</h4>
                <div class="space-y-4">
                    <p class="text-white/50 text-sm leading-relaxed">
                        Dapatkan info promo spesial dan update menu terbaru.
                    </p>
                    <form @submit.prevent="status = 'success'; email = ''" class="relative group">
                        <input
                            type="email" required
                            x-model="email"
                            :disabled="status !== 'idle'"
                            :placeholder="status === 'success' ? 'Terima Kasih!' : 'Email Anda'"
                            :class="status === 'success' ? 'border-accent text-accent placeholder:text-accent' : ''"
                            class="w-full bg-white/5 border border-white/10 px-6 py-4 outline-none focus:border-accent transition-all text-sm disabled:opacity-50"
                        >
                        <button type="submit" :disabled="status !== 'idle'"
                                class="absolute right-2 top-2 bottom-2 bg-accent text-primary px-4 font-bold text-xs uppercase hover:bg-accent-light transition-all disabled:opacity-50 min-w-17.5">
                            <span x-show="status === 'idle'">Kirim</span>
                            <span x-show="status === 'success'">✓</span>
                        </button>
                    </form>
                    <p x-show="status === 'success'" class="text-accent text-[10px] uppercase font-bold tracking-widest">
                        ✓ Anda telah terdaftar
                    </p>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-white/30 text-xs tracking-widest uppercase">
                &copy; {{ date('Y') }} {{ $shopNameUpper }}. Dibuat dengan sepenuh hati untuk pecinta kopi.
            </p>

            <button
                x-data
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="hidden md:flex items-center gap-3 text-accent hover:text-white transition-colors group cursor-pointer border-none bg-none outline-none"
            >
                <span class="text-[10px] uppercase font-bold tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">
                    Kembali ke Atas
                </span>
                <div class="w-10 h-10 border border-accent/20 flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="19" x2="12" y2="5"/>
                        <polyline points="5 12 12 5 19 12"/>
                    </svg>
                </div>
            </button>
        </div>
    </div>

    {{-- Visual Accent - Large Decal --}}
    <div class="absolute -bottom-20 -right-20 text-[200px] font-serif font-bold text-white/[0.02] select-none pointer-events-none whitespace-nowrap">
        {{ $shopNameUpper }}
    </div>
</footer>
