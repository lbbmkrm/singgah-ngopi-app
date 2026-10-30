@php
    $whatsappNumber = preg_replace('/\D/', '', $profile->whatsapp ?? '628123456789');
    if (empty($whatsappNumber)) {
        $whatsappNumber = '628123456789';
    }
    $shopNameStr = $profile->shop_name ?? 'Singgah Ngopi';
    $waText = rawurlencode("Halo {$shopNameStr}, saya ingin booking tempat. Apakah masih tersedia meja untuk hari ini?");
@endphp

<section id="home" class="relative h-screen w-full flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-image.png') }}"
             alt="Suasana kedai kopi Singgah Ngopi"
             class="w-full h-full object-cover scale-105">
        <div class="absolute inset-0 bg-primary/40 backdrop-brightness-[0.8]"></div>
    </div>

    <!-- Content - Centered & Sharp -->
    <div class="relative z-10 max-w-4xl mx-auto text-center px-6">
        <div class="flex flex-col items-center space-y-8">
            <div class="space-y-4">
                <span class="text-accent uppercase tracking-[0.3em] font-bold text-sm block">
                    Nikmati Kopi Pilihan • Sejak 2018
                </span>

                <h1 class="text-5xl md:text-8xl text-white font-serif leading-none tracking-tight">
                    Bikin Tiap Momen <br />
                    Jadi <span class="italic uppercase text-accent-light">Bermakna</span>
                </h1>

                <p class="text-white/80 text-lg md:text-xl max-w-2xl mx-auto font-light tracking-wide leading-relaxed">
                    {{ $profile->description ?? 'Kopi rumahan dengan cita rasa autentik, diseduh dengan sepenuh hati.' }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-5 pt-4 w-full sm:w-auto">
                <a href="#menu"
                   class="bg-accent px-10 py-5 text-primary font-bold flex items-center justify-center gap-3 hover:bg-accent-light transition-all shadow-2xl text-lg select-none">
                    Lihat Menu
                    <span aria-hidden="true">→</span>
                </a>
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $waText }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center gap-3 px-10 py-5 font-bold text-white border border-white/30 hover:bg-white hover:text-primary transition-all backdrop-blur-sm text-lg select-none">
                    Pesan Sekarang
                    <x-dynamic-component component="lucide-phone" class="w-5 h-5 flex-shrink-0" />
                </a>
            </div>
        </div>
    </div>
</section>
