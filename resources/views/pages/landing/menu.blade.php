<section id="menu" class="bg-surface py-20 lg:py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-accent uppercase tracking-widest font-bold text-sm block">MENU SPESIAL</span>
            <h2 class="text-4xl lg:text-5xl font-serif mt-3 text-primary-dark">Daftar Menu Kami</h2>
        </div>

        <!-- Category Tabs -->
        <div class="flex justify-center flex-wrap gap-3 mb-16">
            @foreach ($categories as $category)
                <button
                    wire:click="setCategory({{ $category->id }})"
                    wire:key="cat-{{ $category->id }}"
                    class="px-8 py-3 text-xs font-bold uppercase tracking-widest transition-all cursor-pointer border-none bg-none outline-none
                           {{ $activeCategory === $category->id
                               ? 'bg-primary text-white shadow-lg'
                               : 'bg-background border border-gray-200 hover:border-accent text-text-muted hover:text-primary' }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <!-- Products Grid -->
        <div wire:loading.class="opacity-70"
             class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($products as $product)
                <div wire:key="product-{{ $product->id }}"
                     class="group bg-background overflow-hidden border border-primary/5 hover:shadow-xl transition-all duration-500 flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-square overflow-hidden bg-primary/5">
                            <img src="{{ $product->image ? Storage::url($product->image) : asset('images/placeholder.jpg') }}"
                                 alt="{{ $product->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>

                        <div class="p-8 space-y-3">
                            <div class="flex justify-between items-start gap-4">
                                <div>
                                    <h3 class="font-serif text-xl font-bold text-primary">{{ $product->name }}</h3>
                                    <p class="text-xs text-accent uppercase tracking-widest font-bold mt-1">{{ $product->category->name }}</p>
                                </div>
                                <span class="text-primary font-serif font-bold text-xl whitespace-nowrap">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($product->description)
                                <p class="text-sm text-text-muted leading-relaxed line-clamp-2 pt-3 border-t border-primary/5">
                                    {{ $product->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-text-muted">
                    Belum ada menu untuk kategori ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
