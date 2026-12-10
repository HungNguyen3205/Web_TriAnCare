<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gắn request_id, ngôn ngữ theo người dùng, header bảo mật và chặn index/cache cho vùng riêng tư.
 */
class RequestContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestId = (string) Str::ulid();
        $request->attributes->set('request_id', $requestId);

        $locale = $request->user()?->locale ?? $request->session()->get('locale', config('app.locale'));
        if (in_array($locale, ['vi', 'en'], true)) {
            app()->setLocale($locale);
        }

        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Request-Id', $requestId);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(self), geolocation=(self), bluetooth=(self)');

        $isPublic = $request->routeIs('home', 'public.*', 'pwa.*', 'up');
        if (! $isPublic) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
            if ($request->user() && ! $response->headers->has('Content-Disposition')) {
                // Dữ liệu riêng tư không được lưu ở cache trung gian / bộ nhớ đệm dùng chung.
                $response->headers->set('Cache-Control', 'no-store, private');
            }
        }

        return $response;
    }
}
