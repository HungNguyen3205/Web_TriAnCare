@props(['title' => null, 'description' => null, 'index' => false, 'bodyClass' => ''])
@php
    $user = auth()->user();
    $htmlClass = collect([
        $user?->font_scale === 'large' ? 'fs-large' : null,
        $user?->font_scale === 'xlarge' ? 'fs-xlarge' : null,
        $user?->elder_mode ? 'elder' : null,
        $user?->reduce_motion ? 'reduce-motion' : null,
    ])->filter()->implode(' ');
    $product = brand('product_name');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $htmlClass }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · '.$product : $product.' — '.brand('tagline') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @unless ($index)
        <meta name="robots" content="noindex, nofollow">
    @endunless
    <meta name="theme-color" content="#D9103E">
    <link rel="manifest" href="{{ url('/manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-180.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ $product }}">
    {{ $head ?? '' }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh {{ $bodyClass }}" data-authenticated="{{ $user ? '1' : '0' }}">
    <a href="#main" class="btn btn-dark sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100]">Bỏ qua, tới nội dung chính</a>

    {{-- Trạng thái mất mạng: nói thật, không giả dữ liệu mới. --}}
    <div x-data="networkStatus" x-cloak x-show="offline" role="status" aria-live="polite"
         class="sticky top-0 z-[60] flex items-center justify-center gap-2 bg-charcoal px-4 py-2 text-center text-sm font-semibold text-white">
        <x-icon name="wifi-off" class="size-4" />
        <span>Đang mất kết nối mạng. Thông tin trên trang có thể đã cũ; thao tác mới chưa được gửi.</span>
    </div>

    {{ $slot }}

    @livewireScripts
    @stack('scripts')
</body>
</html>
