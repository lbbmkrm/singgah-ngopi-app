<section id="about" class="bg-background py-20 lg:py-32 scroll-mt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <!-- Left Side: Visual Offset Effect -->
        <div class="relative group">
            <!-- Decorative Border behind image -->
            <div class="absolute -top-6 -left-6 w-full h-full border-2 border-accent/20 -z-10 group-hover:translate-x-6 group-hover:translate-y-6 transition-all duration-500"></div>

            <div class="overflow-hidden shadow-2xl">
                <img src="{{ asset('images/about-image.png') }}"
                     alt="Proses manual brew kopi Singgah Ngopi"
                     class="w-full aspect-4/3 md:aspect-5/4 lg:aspect-square object-cover scale-100 group-hover:scale-105 transition-transform duration-700">
            </div>

            <!-- Floating Info Box -->
            <div class="absolute -bottom-8 -right-8 bg-primary p-8 hidden md:block shadow-2xl select-none">
                <p class="text-accent font-serif text-4xl font-bold">3+</p>
                <p class="text-white text-xs uppercase tracking-widest font-bold">
                    Tahun Pengalaman
                </p>
            </div>
        </div>

        <!-- Right Side: Text Content -->
        <div class="space-y-8">
            <div class="space-y-4">
                <span class="text-accent font-bold uppercase tracking-widest text-sm block">
                    Cerita Di Balik Layar
                </span>
                <h2 class="text-4xl md:text-5xl leading-tight text-primary-dark">
                    Lebih Dari Sekadar <br> Kedai Kopi Biasa.
                </h2>
                <p class="text-text-muted text-lg leading-relaxed">
                    {{ $profile->description ?? 'Kami lahir dari kecintaan akan kopi yang tulus. Setiap biji dipilih dengan teliti, setiap seduhan dilakukan dengan penuh perhatian untuk menyajikan secangkir kopi hangat yang memiliki jiwa.' }}
                </p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 gap-8 pt-4 border-t border-primary/5">
                <div class="space-y-2">
                    <h4 class="text-xl text-primary font-serif font-bold">Biji Pilihan</h4>
                    <p class="text-sm text-text-muted">
                        Kami bekerja sama dengan petani lokal terbaik untuk mendapatkan biji specialty grade pilihan.
                    </p>
                </div>
                <div class="space-y-2">
                    <h4 class="text-xl text-primary font-serif font-bold">Racikan Hati</h4>
                    <p class="text-sm text-text-muted">
                        Setiap cangkir dibuat secara presisi oleh tangan-tangan ahli yang mencintai kopi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
