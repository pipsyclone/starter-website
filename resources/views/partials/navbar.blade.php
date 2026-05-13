<header x-data="{ open: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm border-b border-gray-100">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2" aria-label="{{ config('app.name') }} - Beranda">
                <i class="fa-solid fa-rocket text-indigo-600 text-xl" aria-hidden="true"></i>
                <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Fitur</a>
                <a href="#pricing" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Harga</a>
                <a href="#testimonials" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Testimoni</a>
                <a href="#faq" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">FAQ</a>
                <a href="#cta" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Mulai Sekarang
                </a>
            </div>

            {{-- Mobile Toggle --}}
            <button @@click="open = !open" class="md:hidden p-2 text-gray-600 hover:text-gray-900" aria-label="Toggle menu navigasi" :aria-expanded="open.toString()">
                <i x-show="!open" class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                <i x-show="open" x-cloak class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden pb-4 border-t border-gray-100" role="menu">
            <div class="flex flex-col gap-3 pt-4">
                <a href="#features" role="menuitem" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Fitur</a>
                <a href="#pricing" role="menuitem" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Harga</a>
                <a href="#testimonials" role="menuitem" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Testimoni</a>
                <a href="#faq" role="menuitem" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">FAQ</a>
                <a href="#cta" role="menuitem" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Mulai Sekarang
                </a>
            </div>
        </div>
    </nav>
</header>
