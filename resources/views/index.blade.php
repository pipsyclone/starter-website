@extends('layouts.landing')

@section('title', config('seo.main.title'))
@section('meta_description', config('seo.main.meta_description'))
@section('meta_keywords', config('seo.main.meta_keywords'))
@section('robots', config('seo.main.robots'))
{{-- @section('og_image', config('seo.main.og_image')) --}}

@section('content')
    
    {{-- Sections --}}
    @include('sections.main.hero')
    @include('sections.main.about')
    @include('sections.main.pricing')
    @include('sections.main.testimonials')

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
