<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('title', config('seo.default.title'))</title>
    <meta name="description" content="@yield('meta_description', config('seo.default.meta_description'))">
    <meta name="keywords" content="@yield('meta_keywords', config('seo.default.meta_keywords'))">
    <meta name="robots" content="@yield('robots', config('seo.default.robots'))">
    <meta name="author" content="{{ config('seo.publisher.name') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="publisher" href="{{ config('seo.publisher.url') }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', config('seo.default.title'))">
    <meta property="og:description" content="@yield('meta_description', config('seo.default.meta_description'))">
    <meta property="og:image" content="@yield('og_image', asset(config('seo.default.og_image')))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('seo.default.title') }}">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    <meta property="article:publisher" content="{{ config('seo.publisher.url') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('seo.default.title'))">
    <meta name="twitter:description" content="@yield('meta_description', config('seo.default.meta_description'))">
    <meta name="twitter:image" content="@yield('og_image', asset(config('seo.default.og_image')))">

    {{-- Favicon & Icons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/icon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/icon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="{{ config('seo.default.theme_color') }}">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
          crossorigin="anonymous" referrerpolicy="no-referrer">

    {{-- Fonts with preconnect & preload --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{-- Livewire Styles --}}
    @livewireStyles

    @stack('styles')
</head>
<body class="bg-white text-gray-900 font-sans antialiased">

    {{-- Skip to content (accessibility) --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-indigo-600 focus:text-white focus:rounded-lg">
        Langsung ke konten utama
    </a>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Livewire Scripts (includes Alpine.js) --}}
    @livewireScripts

    @stack('scripts')
</body>
</html>
