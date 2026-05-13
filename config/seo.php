<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Global / Default SEO
    |--------------------------------------------------------------------------
    | Nilai default yang dipakai layout jika halaman tidak override.
    */
    'default' => [
        'title' => env('APP_NAME', 'Laravel'),
        'meta_description' => 'Belajar membuat landing page SEO friendly dengan Laravel',
        'meta_keywords' => '',
        'robots' => 'index, follow',
        'og_image' => '/images/placeholder.jpg',
        'theme_color' => '#4f46e5',
    ],

    /*
    |--------------------------------------------------------------------------
    | Publisher / Organization
    |--------------------------------------------------------------------------
    | Informasi penerbit yang dipakai di meta author, link rel=publisher,
    | Open Graph article:publisher, dan JSON-LD structured data.
    */
    'publisher' => [
        'name' => env('SEO_PUBLISHER_NAME', 'Nama Instansi / Perusahaan'),
        'url' => env('SEO_PUBLISHER_URL', 'https://your-website.com'),
        'logo' => '/images/icons/icon-512x512.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | Landing Page
    |--------------------------------------------------------------------------
    */
    'landing' => [
        'title' => 'Learn Landing - Buat Landing Page SEO Friendly',
        'meta_description' => 'Starter kit landing page SEO friendly dengan Laravel, Tailwind CSS, Livewire, dan Alpine.js. Siap pakai untuk belajar dan produksi.',
        'meta_keywords' => 'landing page, laravel, tailwind css, seo friendly, livewire',
        'robots' => 'index, follow',
    ],

    /*
    |--------------------------------------------------------------------------
    | FAQ (untuk JSON-LD FAQPage schema)
    |--------------------------------------------------------------------------
    */
    'faq' => [
        [
            'question' => 'Apakah starter kit ini gratis?',
            'answer' => 'Ya, starter kit ini sepenuhnya gratis dan open source. Kamu bisa menggunakannya untuk proyek pribadi maupun komersial.',
        ],
        [
            'question' => 'Apakah perlu pengalaman Laravel?',
            'answer' => 'Pengetahuan dasar Laravel akan membantu, tapi dokumentasi kami cukup lengkap untuk pemula sekalipun.',
        ],
        [
            'question' => 'Bagaimana cara deploy?',
            'answer' => 'Kamu bisa deploy ke berbagai platform seperti Vercel, Railway, DigitalOcean, atau shared hosting biasa yang support PHP 8.2+.',
        ],
        [
            'question' => 'Apakah support dark mode?',
            'answer' => 'Saat ini belum include dark mode, tapi bisa ditambahkan dengan mudah menggunakan class dark: dari Tailwind CSS.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Error Pages
    |--------------------------------------------------------------------------
    */
    '404' => [
        'title' => '404 - Halaman Tidak Ditemukan',
        'meta_description' => 'Mohon maaf halaman yang anda cari tidak ditemukan.',
        'robots' => 'noindex, nofollow',
    ],
    '500' => [
        'title' => '500 - Terjadi Kesalahan',
        'meta_description' => 'Server sedang dalam kesalahan yang tidak terduga.',
        'robots' => 'noindex, nofollow',
    ],
    '503' => [
        'title' => '503 - Server Sedang Dalam Perawatan',
        'meta_description' => 'Server sedang dalam perbaikan.',
        'robots' => 'noindex, nofollow',
    ],

];
