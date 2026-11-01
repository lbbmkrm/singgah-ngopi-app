@php
    $instagramUser = ltrim($profile?->instagram ?? '', '@');
    $tiktokUser = ltrim($profile?->tiktok ?? '', '@');
    $whatsappRaw = $profile?->whatsapp ?? '';
    $whatsappClean = preg_replace('/\D/', '', $whatsappRaw);
    $shopNameUpper = strtoupper($profile?->shop_name ?? 'Singgah Ngopi');
@endphp

<footer class="bg-primary-dark relative overflow-hidden pt-20 pb-10 text-white">
    <div class="relative z-10 mx-auto max-w-7xl px-6">
        <div
            class="mb-20 grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4 lg:gap-16"
        >
            {{-- Brand Column --}}
            <div class="space-y-8 lg:col-span-2">
                <div class="font-serif text-3xl font-bold tracking-tight">
                    @php
                        $words = explode(' ', $shopNameUpper, 2);
                    @endphp
                    @if (count($words) > 1)
                        {{ $words[0] }}<span
                         class="text-accent">{{ $words[1] }}</span>
                    @else
                        {{ $shopNameUpper }}
                    @endif
                </div>
                <p class="max-w-sm text-lg leading-relaxed font-light text-white/50 italic">"Karena kopi bukan sekadar rasa, tapi cerita tentang dedikasi dan kehangatan di setiap seduhan."</p>
                <div class="flex gap-4">
                    @if ($instagramUser)
                        <a
                            href="https://instagram.com/{{ $instagramUser }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:bg-accent hover:text-primary group flex h-12 w-12 items-center justify-center border border-white/10 transition-all duration-500"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </a>
                    @endif
                    @if ($tiktokUser)
                        <a
                            href="https://tiktok.com/@{{ $tiktokUser }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:bg-accent hover:text-primary group flex h-12 w-12 items-center justify-center border border-white/10 transition-all duration-500"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0115.54 3h-3.09v12.4a2.592 2.592 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 004.3 1.38V7.3s-1.88.09-3.24-1.48z" />
                            </svg>
                        </a>
                    @endif
                    @if ($whatsappClean)
                        <a
                            href="https://wa.me/{{ $whatsappClean }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:bg-accent hover:text-primary group flex h-12 w-12 items-center justify-center border border-white/10 transition-all duration-500"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Navigation Column --}}
            <div class="space-y-8">
                <h2
                    class="text-accent text-xs font-bold tracking-[0.3em] uppercase"
                >
                    Navigasi
                </h2>
                <nav
                    class="flex flex-col space-y-4 text-xs font-bold tracking-widest uppercase"
                >
                    <a
                        href="#home"
                        class="hover:text-accent w-fit text-white/60 transition-colors duration-300"
                        >Beranda</a
                    >
                    <a
                        href="#menu"
                        class="hover:text-accent w-fit text-white/60 transition-colors duration-300"
                        >Daftar Menu</a
                    >
                    <a
                        href="#about"
                        class="hover:text-accent w-fit text-white/60 transition-colors duration-300"
                        >Cerita Kami</a
                    >
                    <a
                        href="#contact"
                        class="hover:text-accent w-fit text-white/60 transition-colors duration-300"
                        >Kontak</a
                    >
                </nav>
            </div>

            {{-- Newsletter Column (Decorative, non-functional) --}}
            <div class="space-y-8" x-data="{ email: '', status: 'idle' }">
                <h2
                    class="text-accent text-xs font-bold tracking-[0.3em] uppercase"
                >
                    Langganan
                </h2>
                <div class="space-y-4">
                    <p class="text-sm leading-relaxed text-white/50">Dapatkan info promo spesial dan update menu terbaru.</p>
                    <form
                        @submit.prevent="
                            status = 'success';
                            email = '';
                        "
                        class="group relative"
                    >
                        <input
                            type="email"
                            required
                            x-model="email"
                            :disabled="status !== 'idle'"
                            :placeholder="status === 'success'
                                ? 'Terima Kasih!'
                                : 'Email Anda'"
                            :class="status === 'success'
                                ? 'border-accent text-accent placeholder:text-accent'
                                : ''"
                            class="focus:border-accent w-full border border-white/10 bg-white/5 px-6 py-4 text-sm transition-all outline-none disabled:opacity-50"
                        />
                        <button
                            type="submit"
                            :disabled="status !== 'idle'"
                            class="bg-accent text-primary hover:bg-accent-light absolute top-2 right-2 bottom-2 min-w-17.5 px-4 text-xs font-bold uppercase transition-all disabled:opacity-50"
                        >
                            <span x-show="status === 'idle'">Kirim</span>
                            <span x-show="status === 'success'">✓</span>
                        </button>
                    </form>
                    <p
                        x-show="status === 'success'"
                        class="text-accent text-[10px] font-bold tracking-widest uppercase"
                    >✓ Anda telah terdaftar</p>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div
            class="flex flex-col items-center justify-between gap-6 border-t border-white/5 pt-10 md:flex-row"
        >
            <p class="text-xs tracking-widest text-white/30 uppercase">&copy; {{ date('Y') }} {{ $shopNameUpper }}. Dibuat dengan sepenuh hati untuk pecinta kopi.</p>

            <button
                x-data
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="text-accent group hidden cursor-pointer items-center gap-3 border-none bg-none transition-colors outline-none hover:text-white md:flex"
            >
                <span
                    class="text-[10px] font-bold tracking-widest uppercase opacity-0 transition-opacity group-hover:opacity-100"
                >
                    Kembali ke Atas
                </span>
                <div
                    class="border-accent/20 group-hover:bg-accent group-hover:text-primary flex h-10 w-10 items-center justify-center border transition-all"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="19" x2="12" y2="5" />
                        <polyline points="5 12 12 5 19 12" />
                    </svg>
                </div>
            </button>
        </div>
    </div>

    {{-- Visual Accent - Large Decal --}}
    <div
        class="pointer-events-none absolute -right-20 -bottom-20 font-serif text-[200px] font-bold whitespace-nowrap text-white/[0.02] select-none"
    >
        {{ $shopNameUpper }}
    </div>
</footer>
