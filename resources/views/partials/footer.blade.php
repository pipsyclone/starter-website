<footer class="bg-gray-900 text-gray-300" role="contentinfo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <a href="/" class="flex items-center gap-2 mb-4" aria-label="{{ config('seo.publisher.name') }} - Beranda">
                    <i class="fa-solid fa-rocket text-indigo-400 text-xl" aria-hidden="true"></i>
                    <span class="text-xl font-bold text-white">{{ config('seo.publisher.name') }}</span>
                </a>
                <p class="text-sm text-gray-400 max-w-sm">
                    Landing page starter yang SEO friendly, dibangun dengan Laravel, Tailwind CSS, dan Livewire.
                </p>
            </div>

            {{-- Links --}}
            <div>
                <h3 class="text-sm font-semibold text-white mb-3">Navigasi</h3>
                <ul class="space-y-2" role="list">
                    <li><a href="#features" class="text-sm hover:text-white transition">Fitur</a></li>
                    <li><a href="#pricing" class="text-sm hover:text-white transition">Harga</a></li>
                    <li><a href="#testimonials" class="text-sm hover:text-white transition">Testimoni</a></li>
                    <li><a href="#faq" class="text-sm hover:text-white transition">FAQ</a></li>
                </ul>
            </div>

            {{-- Social --}}
            <div>
                <h3 class="text-sm font-semibold text-white mb-3">Ikuti Kami</h3>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-white transition" aria-label="GitHub" rel="noopener noreferrer">
                        <i class="fa-brands fa-github text-xl" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition" aria-label="Twitter / X" rel="noopener noreferrer">
                        <i class="fa-brands fa-x-twitter text-xl" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition" aria-label="Instagram" rel="noopener noreferrer">
                        <i class="fa-brands fa-instagram text-xl" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} {{ config('seo.publisher.name') }}. All rights reserved.</p>
        </div>
    </div>
</footer>
