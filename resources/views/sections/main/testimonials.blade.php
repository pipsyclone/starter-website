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