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
                <p class="text-accent font-serif text-4xl font-bold">2018</p>
                <p class="text-xs font-bold tracking-widest text-white uppercase">Tahun Berdiri</p>
            </div>
        </div>

        <!-- Right Side: Text Content -->
        <div class="space-y-8">
            <div class="space-y-4">
                <span
                    class="text-accent block text-sm font-bold tracking-widest uppercase"
                >
                    Kenalan dengan Singgah Ngopi
                </span>
                <h2
                    class="text-primary-dark text-4xl leading-tight md:text-5xl"
                >
                    Bukan Cuma Tempat <br />
                    untuk Ngopi.
                </h2>
                <p class="text-text-muted text-lg leading-relaxed">
                    {{ $profile->description ?? 'Sejak 2018, Singgah Ngopi hadir sebagai tempat untuk menikmati kopi, ngobrol, dan menghabiskan waktu bersama. Mau sekadar ngopi santai atau berkumpul dengan kawan, silakan singgah.' }}
                </p>
            </div>

            <!-- Quick Stats -->
            <div class="border-primary/5 grid grid-cols-2 gap-8 border-t pt-4">
                <div class="space-y-2">
                    <h3 class="text-primary font-serif text-xl font-bold">
                        Banyak Pilihan
                    </h3>
                    <p class="text-text-muted text-sm">Ada kopi, minuman non-kopi, dan camilan yang bisa dipilih sesuai selera.</p>
                </div>

                <div class="space-y-2">
                    <h3 class="text-primary font-serif text-xl font-bold">
                        Menu Andalan
                    </h3>
                    <p class="text-text-muted text-sm">Jangan lupa coba kopi sanger, salah satu menu andalan di Singgah Ngopi.</p>
                </div>
            </div>
        </div>
</section>
