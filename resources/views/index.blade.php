@extends('layouts.landing')

@section('title', config('seo.landing.title'))
@section('meta_description', config('seo.landing.meta_description'))
@section('meta_keywords', config('seo.landing.meta_keywords'))
@section('robots', config('seo.landing.robots'))

@section('content')

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                {{-- Text --}}
                <div class="text-center lg:text-left">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                        Buat Landing Page
                        <span class="text-indigo-600">SEO Friendly</span>
                        dengan Mudah
                    </h1>
                    <p class="mt-6 text-lg text-gray-600 max-w-2xl">
                        Starter kit lengkap untuk membangun landing page yang cepat, responsif, dan dioptimasi untuk mesin pencari. Dibangun dengan teknologi modern.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#features" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            <i class="fa-solid fa-bolt mr-2"></i>
                            Lihat Fitur
                        </a>
                        <a href="#pricing" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:border-indigo-300 hover:text-indigo-600 transition">
                            <i class="fa-solid fa-tag mr-2"></i>
                            Lihat Harga
                        </a>
                    </div>
                </div>

                {{-- Image --}}
                <div class="flex justify-center lg:justify-end">
                    <img
                        src="{{ asset('images/placeholder.jpg') }}"
                        alt="Ilustrasi pembuatan landing page SEO friendly dengan Laravel dan Tailwind CSS"
                        width="600"
                        height="400"
                        class="rounded-2xl shadow-2xl shadow-indigo-100 w-full max-w-lg object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Fitur Unggulan</h2>
                <p class="mt-4 text-lg text-gray-600">Semua yang kamu butuhkan untuk landing page yang optimal</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-indigo-200 transition">
                        <i class="fa-solid fa-magnifying-glass text-indigo-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">SEO Optimized</h3>
                    <p class="text-gray-600 text-sm">Meta tags, structured data, sitemap, dan semantic HTML sudah terkonfigurasi dari awal.</p>
                </div>

                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-200 transition">
                        <i class="fa-solid fa-mobile-screen text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Fully Responsive</h3>
                    <p class="text-gray-600 text-sm">Tampil sempurna di semua ukuran layar, dari mobile hingga desktop.</p>
                </div>

                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-200 transition">
                        <i class="fa-solid fa-gauge-high text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Performa Tinggi</h3>
                    <p class="text-gray-600 text-sm">Dioptimasi untuk Core Web Vitals dengan skor Lighthouse yang tinggi.</p>
                </div>

                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-orange-200 transition">
                        <i class="fa-solid fa-wand-magic-sparkles text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tailwind CSS</h3>
                    <p class="text-gray-600 text-sm">Utility-first CSS framework untuk styling yang cepat dan konsisten.</p>
                </div>

                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-pink-200 transition">
                        <i class="fa-solid fa-arrows-rotate text-pink-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Livewire</h3>
                    <p class="text-gray-600 text-sm">Komponen interaktif tanpa menulis JavaScript kompleks. Reactive dan real-time.</p>
                </div>

                <div class="p-6 rounded-xl border border-gray-100 hover:border-indigo-100 hover:shadow-lg transition group">
                    <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-cyan-200 transition">
                        <i class="fa-solid fa-mountain-sun text-cyan-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Alpine.js</h3>
                    <p class="text-gray-600 text-sm">Interaktivitas ringan langsung di HTML. Toggle, dropdown, modal, tanpa build step.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Section --}}
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Pilihan Harga</h2>
                <p class="mt-4 text-lg text-gray-600">Pilih paket yang sesuai kebutuhanmu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-gray-900">Starter</h3>
                    <div class="mt-4">
                        <span class="text-4xl font-bold text-gray-900">Gratis</span>
                    </div>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> 1 Landing Page
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> SEO Basic
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> Responsive Design
                        </li>
                    </ul>
                    <a href="#" class="mt-8 block text-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:border-indigo-300 transition">
                        Mulai Gratis
                    </a>
                </div>

                <div class="bg-indigo-600 rounded-2xl p-8 border-2 border-indigo-600 shadow-xl relative">
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-500 text-white text-xs font-medium px-3 py-1 rounded-full">
                        Populer
                    </span>
                    <h3 class="text-lg font-semibold text-white">Pro</h3>
                    <div class="mt-4">
                        <span class="text-4xl font-bold text-white">Rp 99k</span>
                        <span class="text-indigo-200 text-sm">/bulan</span>
                    </div>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-center gap-2 text-sm text-indigo-100">
                            <i class="fa-solid fa-check text-indigo-200"></i> Unlimited Landing Page
                        </li>
                        <li class="flex items-center gap-2 text-sm text-indigo-100">
                            <i class="fa-solid fa-check text-indigo-200"></i> SEO Advanced
                        </li>
                        <li class="flex items-center gap-2 text-sm text-indigo-100">
                            <i class="fa-solid fa-check text-indigo-200"></i> Analytics Dashboard
                        </li>
                        <li class="flex items-center gap-2 text-sm text-indigo-100">
                            <i class="fa-solid fa-check text-indigo-200"></i> Custom Domain
                        </li>
                    </ul>
                    <a href="#" class="mt-8 block text-center px-4 py-2 bg-white rounded-lg text-sm font-medium text-indigo-600 hover:bg-indigo-50 transition">
                        Pilih Pro
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-gray-900">Enterprise</h3>
                    <div class="mt-4">
                        <span class="text-4xl font-bold text-gray-900">Custom</span>
                    </div>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> Semua fitur Pro
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> Priority Support
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> SLA 99.9%
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i> Dedicated Server
                        </li>
                    </ul>
                    <a href="#" class="mt-8 block text-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:border-indigo-300 transition">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials Section --}}
    <section id="testimonials" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Apa Kata Mereka</h2>
                <p class="mt-4 text-lg text-gray-600">Testimoni dari pengguna yang sudah mencoba</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ([
                    ['name' => 'Budi Santoso', 'role' => 'Freelance Developer', 'text' => 'Starter kit ini sangat membantu saya membangun landing page client dengan cepat. SEO-nya langsung bagus tanpa effort tambahan.'],
                    ['name' => 'Sari Dewi', 'role' => 'Digital Marketer', 'text' => 'Skor PageSpeed langsung 90+ tanpa optimasi manual. Sangat recommended untuk yang butuh landing page cepat.'],
                    ['name' => 'Andi Pratama', 'role' => 'Startup Founder', 'text' => 'Livewire + Alpine.js bikin interaksi halaman smooth tanpa harus setup React atau Vue. Simpel dan powerful.'],
                ] as $testimonial)
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex items-center gap-1 mb-4">
                        <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                        <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                        <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                        <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                        <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">"{{ $testimonial['text'] }}"</p>
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/placeholder.jpg') }}"
                            alt="Foto {{ $testimonial['name'] }}"
                            width="40"
                            height="40"
                            loading="lazy"
                            class="w-10 h-10 rounded-full object-cover"
                        >
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $testimonial['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $testimonial['role'] }}</p>
                            </div>
                        </img>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section id="faq" class="py-20 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Pertanyaan Umum</h2>
                <p class="mt-4 text-lg text-gray-600">Jawaban untuk pertanyaan yang sering ditanyakan</p>
            </div>

            <div class="space-y-4">
                @foreach (config('seo.faq') as $faq)
                <div x-data="{ open: false }" class="bg-white rounded-lg border border-gray-200">
                    <button @@click="open = !open" class="w-full flex items-center justify-between p-4 text-left">
                        <span class="text-sm font-medium text-gray-900">{{ $faq['question'] }}</span>
                        <i class="fa-solid fa-chevron-down text-gray-400 text-sm transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-collapse x-cloak>
                        <p class="px-4 pb-4 text-sm text-gray-600">{{ $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section id="cta" class="py-20 bg-indigo-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white">Siap Memulai?</h2>
            <p class="mt-4 text-lg text-indigo-100">Bangun landing page SEO friendly pertamamu sekarang juga.</p>
            <div class="mt-8">
                <a href="#" class="inline-flex items-center px-8 py-3 bg-white text-indigo-600 font-medium rounded-lg hover:bg-indigo-50 transition shadow-lg">
                    <i class="fa-solid fa-rocket mr-2"></i>
                    Mulai Sekarang — Gratis
                </a>
            </div>
        </div>
    </section>

    {{-- JSON-LD Structured Data: WebPage + FAQPage --}}
    @php
        $webPageSchema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => config('seo.landing.title'),
            'description' => config('seo.landing.meta_description'),
            'url' => url('/'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('seo.publisher.name'),
                'url' => config('seo.publisher.url'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset(config('seo.publisher.logo')),
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $faqEntities = collect(config('seo.faq'))->map(fn ($item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['answer'],
            ],
        ])->toArray();

        $faqSchema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">{!! $webPageSchema !!}</script>
    <script type="application/ld+json">{!! $faqSchema !!}</script>
@endsection
