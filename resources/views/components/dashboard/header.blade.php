@props (['title' => 'Dashboard', 'subtitle' => 'Panel admin POS Coffee'])

<header class="border-b border-slate-200 bg-white shadow-sm">
    <div
        class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
    >
        <div class="flex items-center gap-3">
            <div
                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-sm"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 6 C22 4, 25 2, 25 6 C25 10, 28 8, 28 12" />
                    <path d="M30 4 C30 2, 33 0, 33 4 C33 8, 36 6, 36 10" />
                    <path d="M10 20 Q10 44 32 44 Q54 44 54 20 Z" />
                    <path d="M54 26 Q62 26 62 33 Q62 40 54 40" />
                    <line x1="6" y1="48" x2="58" y2="48" />
                    <path d="M6 48 Q10 54 32 54 Q54 54 58 48" />
                </svg>
            </div>
            <div>
                <p class="text-lg font-semibold text-slate-900">{{ $title }}</p>
                <p class="text-sm text-slate-500">{{ $subtitle }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button
                class="hidden rounded-full bg-amber-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-600 sm:inline-flex"
            >
                + Buat Pesanan
            </button>

            <div
                class="flex items-center gap-3 rounded-full border border-slate-200 bg-slate-50 px-3 py-2"
            >
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-300 text-sm font-semibold text-slate-700"
                >
                    AD
                </div>
                <div class="hidden sm:block">
                    <p class="text-sm font-medium text-slate-800">Admin</p>
                    <p class="text-xs text-slate-500">Online</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button
                    type="submit"
                    class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
