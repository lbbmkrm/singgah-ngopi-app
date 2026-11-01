<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ShopProfile;
use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.landing-page')]
class extends Component
{
    public ?int $activeCategory = null;

    public function mount(): void
    {
        $this->activeCategory = Category::orderBy('name', 'asc')->first()?->id;
    }

    public function setCategory($categoryId): void
    {
        $this->activeCategory = $categoryId;
    }

    public function with(): array
    {
        return [
            'profile' => ShopProfile::first(),
            'categories' => Category::orderBy('name', 'asc')->get(),
            'products' => Product::with('category')
                ->where('is_active', true)
                ->when($this->activeCategory, fn ($q) => $q->where('category_id', $this->activeCategory))
                ->orderBy('name')
                ->get(),
        ];
    }
};

?>

<div class="min-h-screen bg-white">
    {{-- ===================== NAVBAR ===================== --}}
    @include ('pages.landing.navbar')

    {{-- ===================== HERO ===================== --}}
    <main id="main-content">
    @include ('pages.landing.hero')

    {{-- ===================== ABOUT ===================== --}}
    @include ('pages.landing.about')

    {{-- ===================== MENU ===================== --}}
    @include ('pages.landing.menu')

    {{-- ===================== INFO & LOKASI ===================== --}}
    @include ('pages.landing.contact')
    </main>

    {{-- ===================== FOOTER ===================== --}}
    @include ('pages.landing.footer')
</div>
