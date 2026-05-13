@extends('layouts.errors')

@section('title', config('seo.404.title'))
@section('meta_description', config('seo.404.meta_description'))
@section('robots', config('seo.404.robots'))

@section('content')
<div class="text-center max-w-md">
    <div class="w-20 h-20 mx-auto mb-8 bg-indigo-100 rounded-full flex items-center justify-center">
        <i class="fa-solid fa-compass text-3xl text-indigo-600"></i>
    </div>
    <p class="text-7xl font-bold text-indigo-600 tracking-tight">404</p>
    <h1 class="mt-3 text-xl font-semibold text-gray-900">Halaman Tidak Ditemukan</h1>
    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
        Halaman yang kamu cari mungkin sudah dipindahkan, dihapus, atau belum pernah ada.
    </p>
    <div class="mt-8 flex flex-col items-center gap-3">
        <a href="/" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
            <i class="fa-solid fa-house"></i>
            Kembali ke Beranda
        </a>
        <a href="javascript:history.back()" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fa-solid fa-arrow-left"></i>
            Halaman Sebelumnya
        </a>
    </div>
    <div class="mt-12 pt-6 border-t border-gray-200">
        <p class="text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('seo.publisher.name') }}</p>
    </div>
</div>
@endsection
