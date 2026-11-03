<section id="menu" class="bg-surface px-6 py-20 lg:py-32">
    <div class="mx-auto max-w-7xl">
        <div class="mb-16 text-center">
            <span
                class="text-accent block text-sm font-bold tracking-widest uppercase"
                >MENU SPESIAL</span
            >
            <h2 class="text-primary-dark mt-3 font-serif text-4xl lg:text-5xl">
                Daftar Menu Kami
            </h2>
        </div>

        <!-- Category Tabs -->
        <div class="mb-16 flex flex-wrap justify-center gap-3">
            @foreach ($categories as $category)
                <button
                    wire:click="setCategory({{ $category->id }})"
                    wire:key="cat-{{ $category->id }}"
                    class="px-8 py-3 text-xs font-bold uppercase tracking-widest transition-all cursor-pointer border-none bg-none outline-none
                           {{ $activeCategory === $category->id
                               ? 'bg-primary text-white shadow-lg'
                               : 'bg-background border border-gray-200 hover:border-accent text-text-muted hover:text-primary' }}"
                >
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <!-- Products Grid -->
        <div
            wire:loading.class="opacity-70"
            class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
        >
            @forelse ($products as $product)
                <div
                    wire:key="product-{{ $product->id }}"
                    class="group bg-background border-primary/5 flex flex-col justify-between overflow-hidden border transition-all duration-500 hover:shadow-xl"
                >
                    <div>
                        <div
                            class="bg-primary/5 relative aspect-square overflow-hidden"
                        >
                            <img
                                src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.png') }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                            />
                        </div>

                        <div class="space-y-3 p-8">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3
                                        class="text-primary font-serif text-xl font-bold"
                                    >
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-accent mt-1 text-xs font-bold tracking-widest uppercase">{{ $product->category->name }}</p>
                                </div>
                                <span
                                    class="text-primary font-serif text-xl font-bold whitespace-nowrap"
                                >
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($product->description)
                                <p class="text-text-muted border-primary/5 line-clamp-2 border-t pt-3 text-sm leading-relaxed">
                                    {{ $product->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-text-muted col-span-full py-12 text-center">
                    Belum ada menu untuk kategori ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
