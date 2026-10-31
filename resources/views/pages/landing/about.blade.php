<section
    id="about"
    class="bg-background scroll-mt-20 overflow-hidden py-20 lg:py-32"
>
    <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 lg:grid-cols-2">
        <!-- Left Side: Visual Offset Effect -->
        <div class="group relative">
            <!-- Decorative Border behind image -->
            <div
                class="border-accent/20 absolute -top-6 -left-6 -z-10 h-full w-full border-2 transition-all duration-500 group-hover:translate-x-6 group-hover:translate-y-6"
            ></div>

            <div class="overflow-hidden shadow-2xl">
                <img
                    src="{{ asset('images/about-image.png') }}"
                    alt="Proses manual brew kopi Singgah Ngopi"
                    class="aspect-4/3 w-full scale-100 object-cover transition-transform duration-700 group-hover:scale-105 md:aspect-5/4 lg:aspect-square"
                />
            </div>

            <!-- Floating Info Box -->
            <div
                class="bg-primary absolute -right-8 -bottom-8 hidden p-8 shadow-2xl select-none md:block"
            >
                <p class="text-accent font-serif text-4xl font-bold">3+</p>
                <p class="text-xs font-bold tracking-widest text-white uppercase">Tahun Pengalaman</p>
            </div>
        </div>

        <!-- Right Side: Text Content -->
        <div class="space-y-8">
            <div class="space-y-4">
                <span
                    class="text-accent block text-sm font-bold tracking-widest uppercase"
                >
                    Cerita Di Balik Layar
                </span>
                <h2
                    class="text-primary-dark text-4xl leading-tight md:text-5xl"
                >
                    Lebih Dari Sekadar <br />
                    Kedai Kopi Biasa.
                </h2>
                <p class="text-text-muted text-lg leading-relaxed">
                    {{ $profile->description ?? 'Kami lahir dari kecintaan akan kopi yang tulus. Setiap biji dipilih dengan teliti, setiap seduhan dilakukan dengan penuh perhatian untuk menyajikan secangkir kopi hangat yang memiliki jiwa.' }}
                </p>
            </div>

            <!-- Quick Stats -->
            <div class="border-primary/5 grid grid-cols-2 gap-8 border-t pt-4">
                <div class="space-y-2">
                    <h4 class="text-primary font-serif text-xl font-bold">
                        Biji Pilihan
                    </h4>
                    <p class="text-text-muted text-sm">Kami bekerja sama dengan petani lokal terbaik untuk mendapatkan biji specialty grade pilihan.</p>
                </div>
                <div class="space-y-2">
                    <h4 class="text-primary font-serif text-xl font-bold">
                        Racikan Hati
                    </h4>
                    <p class="text-text-muted text-sm">Setiap cangkir dibuat secara presisi oleh tangan-tangan ahli yang mencintai kopi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
