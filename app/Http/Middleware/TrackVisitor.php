<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SiteAnalytics;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $response->isSuccessful()
            && $this->shouldTrack($request)
        ) {
            try {
                SiteAnalytics::track($request);
            } catch (\Exception $e) {
                \Log::error('Analytics tracking error: ' . $e->getMessage());
            }
        }

        return $response;
    }

    private function shouldTrack(Request $request): bool
    {
        if (
            $request->is('gestion-nm/*')
            || $request->is('api/*')
            || $request->is('storage/*')
            || $request->is('css/*')
            || $request->is('js/*')
            || $request->is('images/*')
            || $request->is('favicon.ico')
            || $request->is('robots.txt')
            || $request->is('sitemap*.xml')
        ) {
            return false;
        }

        $path = strtolower($request->path());
        if (preg_match('/\.(?:css|js|mjs|map|jpg|jpeg|png|gif|svg|webp|ico|avif|woff2?|ttf|eot|pdf|zip|mp4|webm)$/i', $path)) {
            return false;
        }

        $userAgent = strtolower((string) $request->userAgent());
        if ($userAgent === '') {
            return false;
        }

        return ! preg_match('/(?:bot|crawler|spider|crawling|slurp|bingpreview|facebookexternalhit|facebot|twitterbot|linkedinbot|headlesschrome)/i', $userAgent);
    }
}

