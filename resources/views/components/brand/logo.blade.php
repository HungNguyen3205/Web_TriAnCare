@props(['size' => 'md', 'tone' => 'light', 'sub' => null])
@php
    $mark = ['sm' => 'size-8', 'md' => 'size-10', 'lg' => 'size-12'][$size] ?? 'size-10';
    $text = ['sm' => 'text-lg', 'md' => 'text-xl', 'lg' => 'text-2xl'][$size] ?? 'text-xl';
    $name = brand('product_name');
    [$first, $rest] = array_pad(explode(' ', $name, 2), 2, '');
@endphp
{{-- Wordmark DANAVA Care (thiết kế riêng; thay bằng logo gốc khi chủ dự án cung cấp). --}}
<span {{ $attributes->class('inline-flex items-center gap-3') }}>
    <svg class="{{ $mark }} shrink-0" viewBox="0 0 48 48" aria-hidden="true">
        <defs>
            <linearGradient id="dnv-mark" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#FF6699"/><stop offset=".55" stop-color="#D9103E"/><stop offset="1" stop-color="#A32F98"/>
            </linearGradient>
        </defs>
        <path fill="url(#dnv-mark)" d="M13 6h12c11 0 19 7.6 19 18s-8 18-19 18H9.5a3.5 3.5 0 0 1-3.4-4.4l6-22.5A3.5 3.5 0 0 1 13 6Z"/>
        <path fill="#fff" fill-opacity=".94" d="M19.6 16.5h5.2c4.6 0 7.9 3.1 7.9 7.5s-3.3 7.5-7.9 7.5h-7.6a1.4 1.4 0 0 1-1.35-1.76l2.4-9.2a1.4 1.4 0 0 1 1.35-1.04Z" transform="translate(0 0)"/>
        <path fill="url(#dnv-mark)" d="M24.2 20.6c1 0 1.8.5 2.3 1.2.5-.7 1.3-1.2 2.3-1.2 1.6 0 2.8 1.3 2.8 2.9 0 2.6-3.2 4.7-5.1 6-1.9-1.300-5.1-3.4-5.1-6 0-1.6 1.200-2.900 2.800-2.900Z" transform="translate(-2.300 -1.100) scale(.96)"/>
    </svg>
    <span class="flex flex-col leading-tight">
        <span class="{{ $text }} font-bold tracking-tight {{ $tone === 'dark' ? 'text-white' : 'text-ink' }}">
            <span class="{{ $tone === 'dark' ? 'text-white' : 'text-brand' }}">{{ $first }}</span> {{ $rest }}
        </span>
        @if ($sub)
            <span class="text-sm font-medium {{ $tone === 'dark' ? 'text-white/70' : 'text-ink-soft' }}">{{ $sub }}</span>
        @endif
    </span>
</span>
