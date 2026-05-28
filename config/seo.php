<?php

return [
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
        'logo' => '/images/placeholder.jpg',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO PAGE
    |--------------------------------------------------------------------------
    */
    'main' => [
        'title' => 'Learn Landing - Buat Landing Page SEO Friendly',
        'meta_description' => 'Starter kit landing page SEO friendly dengan Laravel, Tailwind CSS, Livewire, dan Alpine.js. Siap pakai untuk belajar dan produksi.',
        'meta_keywords' => 'landing page, laravel, tailwind css, seo friendly, livewire',
        'robots' => 'index, follow',
        'og_image' => '/images/placeholder.jpg',
        'theme_color' => '#395aff',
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
