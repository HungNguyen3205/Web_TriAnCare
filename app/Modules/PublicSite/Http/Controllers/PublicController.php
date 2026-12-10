<?php

namespace App\Modules\PublicSite\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Membership\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'plans' => Plan::where('status', 'active')->orderBy('sort')->get(),
        ]);
    }

    public function terms(): View
    {
        return view('public.legal', ['doc' => 'terms']);
    }

    public function privacy(): View
    {
        return view('public.legal', ['doc' => 'privacy']);
    }

    public function offline(): View
    {
        return view('public.offline');
    }

    public function manifest(): JsonResponse
    {
        $name = brand('product_name');

        return response()->json([
            'name' => $name,
            'short_name' => $name,
            'description' => brand('tagline'),
            'lang' => 'vi',
            'start_url' => '/app?source=pwa',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#FAF6F3',
            'theme_color' => '#D9103E',
            'icons' => [
                ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function sitemap(): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ([route('home'), route('public.terms'), route('public.privacy')] as $url) {
            $xml .= '<url><loc>'.e($url).'</loc></url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }
}
