<?php

use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

Route::get('/', function () {
    return view('index');
});

// Dynamic robots.txt
Route::get('/robots.txt', function () {
    $sitemapUrl = url('/sitemap.xml');

    $content = "User-agent: *\nDisallow:\nAllow: /\n\nSitemap: {$sitemapUrl}\n";

    return response($content, 200)->header('Content-Type', 'text/plain');
});

// Generate sitemap
Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create()
        ->add(Url::create('/')
            ->setPriority(1.0)
            ->setChangeFrequency('weekly'));

    return $sitemap->toResponse(request());
});
