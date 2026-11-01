@php
    $instagramUser = ltrim($profile?->instagram ?? '', '@');
    $tiktokUser = ltrim($profile?->tiktok ?? '', '@');
    $whatsappRaw = $profile?->whatsapp ?? '';
    $whatsappClean = preg_replace('/\D/', '', $whatsappRaw);
    $addressEncoded = urlencode($profile?->address ?? '');
@endphp

<section
    id="contact"
    class="bg-primary relative overflow-hidden py-24 text-white lg:py-40"
>
    <!-- Cinematic Background Image -->
    <div class="absolute inset-0 z-0">
        <img
            src="{{ asset('images/caffe-interior.jpg') }}"
            alt="Cafe Interior"
            class="h-full w-full object-cover opacity-20 brightness-50 grayscale"
        />
        <!-- Dark Gradient Overlay for Readability -->
        <div
            class="from-primary via-primary/90 absolute inset-0 bg-gradient-to-r to-transparent"
        ></div>
        <div
            class="from-primary absolute inset-0 bg-gradient-to-t via-transparent to-transparent"
        ></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-6">
        <div class="max-w-5xl space-y-16 lg:space-y-24">
            <!-- Header Section -->
            <div class="max-w-3xl space-y-6">
                <span
                    class="text-accent block text-xs font-bold tracking-[0.4em] uppercase"
                >
                    Alamat & Kontak
                </span>
                <h2
                    class="font-serif text-5xl leading-[1.1] tracking-tight text-white md:text-7xl lg:text-8xl"
                >
                    Ruang Tenang di <br />
                    Tengah Kota.
                </h2>
                <p class="max-w-xl text-lg leading-relaxed font-light text-white/50 md:text-xl">Mampir yuk, pintu kami selalu terbuka untuk secangkir kehangatanmu di tengah hiruk pikuk kota.</p>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <!-- Location Card -->
                <div
                    class="bg-surface/5 border-surface/10 hover:border-accent/50 group flex h-full flex-col justify-between border p-10 backdrop-blur-md transition-all duration-500"
                >
                    <div>
                        <div
                            class="bg-accent/10 group-hover:bg-accent mb-8 flex h-12 w-12 items-center justify-center transition-colors duration-500"
                        >
                            <!-- Map Pin Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-accent group-hover:text-primary h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3
                            class="text-surface mb-4 font-serif text-2xl font-bold"
                        >
                            Lokasi
                        </h3>
                        <p class="text-surface/60 mb-8 text-base leading-relaxed">
                            {{ $profile?->address ?? 'Desa Sei Mencirim, Kecamatan Sunggal, Kabupaten Deli Serdang' }}
                        </p>
                    </div>
                    @if ($profile?->address)
                        <a
                            href="https://www.google.com/maps?q={{ $addressEncoded }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-accent decoration-none flex items-center gap-2 text-xs font-bold tracking-widest uppercase transition-all hover:gap-4"
                        >
                            Petunjuk Jalan
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @endif
                </div>

                <!-- Hours Card -->
                <div
                    class="bg-surface/5 border-surface/10 hover:border-accent/50 group flex h-full flex-col justify-between border p-10 backdrop-blur-md transition-all duration-500"
                >
                    <div>
                        <div
                            class="bg-accent/10 group-hover:bg-accent mb-8 flex h-12 w-12 items-center justify-center transition-colors duration-500"
                        >
                            <!-- Clock Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-accent group-hover:text-primary h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="mb-4 flex items-center justify-between">
                            <h3
                                class="text-surface font-serif text-2xl font-bold"
                            >
                                Jam Buka
                            </h3>
                            @if ($profile && $profile->is_open)
                                <span
                                    class="rounded border border-emerald-500/30 bg-emerald-500/20 px-3 py-1 text-xs font-bold tracking-wider text-emerald-400 uppercase"
                                    >BUKA</span
                                >
                            @else
                                <span
                                    class="rounded border border-rose-500/30 bg-rose-500/20 px-3 py-1 text-xs font-bold tracking-wider text-rose-400 uppercase"
                                    >TUTUP</span
                                >
                            @endif
                        </div>
                        <div class="text-surface/60 space-y-3 text-base">
                            <div
                                class="border-surface/5 flex justify-between border-b pb-2"
                            >
                                <span>Operasional</span>
                                <span
                                    class="text-surface font-medium"
                                    >{{ $profile?->opening_hours ?? '08:00 - 22:00' }}</span
                                >
                            </div>
                        </div>
                    </div>
                    <p class="text-surface/30 pt-8 text-[10px] tracking-[0.2em] uppercase">Pemesanan terakhir: 30 menit sebelum tutup</p>
                </div>

                <!-- Contact & Socials Card -->
                <div
                    class="bg-surface/5 border-surface/10 hover:border-accent/50 group flex h-full flex-col justify-between border p-10 backdrop-blur-md transition-all duration-500"
                >
                    <div>
                        <div
                            class="bg-accent/10 group-hover:bg-accent mb-8 flex h-12 w-12 items-center justify-center transition-colors duration-500"
                        >
                            <!-- Phone Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-accent group-hover:text-primary h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <h3
                            class="text-surface mb-4 font-serif text-2xl font-bold"
                        >
                            Terhubung
                        </h3>
                        <div class="space-y-4">
                            @if ($whatsappClean)
                                <a
                                    href="https://wa.me/{{ $whatsappClean }}"
                                    target="_blank"
                                    class="text-surface/70 hover:text-accent decoration-none block text-lg transition-colors"
                                >
                                    +{{ $whatsappRaw }}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-4 pt-10">
                        @if ($instagramUser)
                            <a
                                href="https://instagram.com/{{ $instagramUser }}"
                                target="_blank"
                                class="border-surface/10 text-surface/60 hover:bg-accent hover:text-primary flex h-10 w-10 items-center justify-center border transition-all"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                class="border-surface/10 text-surface/60 hover:bg-accent hover:text-primary flex h-10 w-10 items-center justify-center border transition-all"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0115.54 3h-3.09v12.4a2.592 2.592 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 004.3 1.38V7.3s-1.88.09-3.24-1.48z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
