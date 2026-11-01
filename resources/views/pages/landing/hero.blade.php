@php
    $whatsappNumber = preg_replace('/\D/', '', $profile->whatsapp ?? '628123456789');
    if (empty($whatsappNumber)) {
        $whatsappNumber = '628123456789';
    }
    $shopNameStr = $profile->shop_name ?? 'Singgah Ngopi';
    $waText = rawurlencode("Halo {$shopNameStr}, saya ingin booking tempat. Apakah masih tersedia meja untuk hari ini?");
@endphp

<section
    id="home"
    class="relative flex h-screen w-full items-center justify-center overflow-hidden"
>
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img
            src="{{ asset('images/hero-image.png') }}"
            alt="Suasana kedai kopi Singgah Ngopi"
            class="h-full w-full scale-105 object-cover"
        />
        <div
            class="bg-primary/40 absolute inset-0 backdrop-brightness-[0.8]"
        ></div>
    </div>

    <!-- Content - Centered & Sharp -->
    <div class="relative z-10 mx-auto max-w-4xl px-6 text-center">
        <div class="flex flex-col items-center space-y-8">
            <div class="space-y-4">
                <span
                    class="text-accent block text-sm font-bold tracking-[0.3em] uppercase"
                >
                    Tempat Nongkrong dan Ngopi • Sejak 2018
                </span>

                <h1
                    class="font-serif text-5xl leading-none tracking-tight text-white md:text-6xl"
                >
                    Ngopi Santai, <br />
                    Cerita Jadi
                    <span class="text-accent-light uppercase italic">
                        Panjang
                    </span>
                </h1>

                <p class="mx-auto max-w-2xl text-lg leading-relaxed font-light tracking-wide text-white/80 md:text-xl">Tempat yang pas untuk ngopi santai, ngobrol, dan menghabiskan waktu bersama kawan.</p>

                <p class="mx-auto max-w-2xl text-base leading-relaxed tracking-wide text-white/80">Berlokasi di Desa Sei Mencirim, Sunggal, Singgah Ngopi sudah menemani kawan-kawan sejak 2018. Ada kopi sanger, minuman non-kopi, sampai camilan untuk menemani waktu santai.</p>
            </div>

            <div class="flex w-full flex-col gap-5 pt-4 sm:w-auto sm:flex-row">
                <a
                    href="#menu"
                    class="bg-accent text-primary hover:bg-accent-light flex items-center justify-center gap-3 px-10 py-5 text-lg font-bold shadow-2xl transition-all select-none"
                >
                    Cek Menu
                    <span aria-hidden="true">→</span>
                </a>
                <a
                    href="https://wa.me/{{ $whatsappNumber }}?text={{ $waText }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hover:text-primary flex items-center justify-center gap-3 border border-white/30 px-10 py-5 text-lg font-bold text-white backdrop-blur-sm transition-all select-none hover:bg-white"
                >
                    Hubungi Kami
                    <x-dynamic-component
                        component="lucide-phone"
                        class="h-5 w-5 flex-shrink-0"
                    />
                </a>
            </div>
        </div>
    </div>
</section>
