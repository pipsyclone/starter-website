@extends('layouts.errors')

@section('title', config('seo.500.title'))
@section('meta_description', config('seo.500.meta_description'))
@section('robots', config('seo.500.robots'))

@section('content')
<div class="text-center max-w-md">
    <div class="w-20 h-20 mx-auto mb-8 bg-red-100 rounded-full flex items-center justify-center">
        <i class="fa-solid fa-triangle-exclamation text-3xl text-red-600"></i>
    </div>
    <p class="text-7xl font-bold text-red-600 tracking-tight">500</p>
    <h1 class="mt-3 text-xl font-semibold text-gray-900">Terjadi Kesalahan</h1>
    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
        Maaf, ada yang tidak beres di server kami. Tim teknis sudah diberitahu dan sedang memperbaikinya.
    </p>
    <div class="mt-8 flex flex-col items-center gap-3">
        <a href="/" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
            <i class="fa-solid fa-house"></i>
            Kembali ke Beranda
        </a>
        <a href="javascript:location.reload()" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fa-solid fa-rotate-right"></i>
            Coba Lagi
        </a>
    </div>
    <div class="mt-12 pt-6 border-t border-gray-200">
        <p class="text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('seo.publisher.name') }}</p>
    </div>
</div>
@endsection
