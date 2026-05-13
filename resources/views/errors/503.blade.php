@extends('layouts.errors')

@section('title', config('seo.503.title'))
@section('meta_description', config('seo.503.meta_description'))
@section('robots', config('seo.503.robots'))

@section('content')
<div class="text-center max-w-md">
    <div class="w-20 h-20 mx-auto mb-8 bg-amber-100 rounded-full flex items-center justify-center">
        <i class="fa-solid fa-wrench text-3xl text-amber-600"></i>
    </div>
    <p class="text-7xl font-bold text-amber-600 tracking-tight">503</p>
    <h1 class="mt-3 text-xl font-semibold text-gray-900">Sedang Maintenance</h1>
    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
        Kami sedang melakukan pemeliharaan untuk meningkatkan layanan. Silakan kembali beberapa saat lagi.
    </p>
    <div class="mt-8 flex flex-col items-center gap-3">
        <a href="javascript:location.reload()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
            <i class="fa-solid fa-rotate-right"></i>
            Refresh Halaman
        </a>
    </div>
    <div class="mt-12 pt-6 border-t border-gray-200">
        <p class="text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('seo.publisher.name') }}</p>
    </div>
</div>
@endsection
