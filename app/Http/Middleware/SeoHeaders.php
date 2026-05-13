<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SeoHeaders
{
    /**
     * Add SEO-related HTTP headers to the response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // X-Robots-Tag: instruct crawlers via HTTP header
        $robots = config('seo.default.robots', 'index, follow');
        $response->headers->set('X-Robots-Tag', $robots);

        return $response;
    }
}
