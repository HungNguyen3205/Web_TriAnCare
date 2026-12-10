@props(['name' => '?', 'tone' => 'rose', 'size' => 'md', 'src' => null])
@php
    $sizes = ['xs' => 'size-7 text-xs', 'sm' => 'size-9 text-sm', 'md' => 'size-11 text-base', 'lg' => 'size-14 text-xl', 'xl' => 'size-20 text-3xl'];
    $parts = preg_split('/\s+/', trim((string) $name));
    $initial = mb_strtoupper(mb_substr(end($parts) ?: '?', 0, 1));
@endphp
@if ($src)
    <img src="{{ $src }}" alt="" {{ $attributes->class(['rounded-full object-cover', $sizes[$size] ?? $sizes['md']]) }}>
@else
    <span aria-hidden="true" {{ $attributes->class(['avatar', 'avatar-'.$tone, $sizes[$size] ?? $sizes['md']]) }}>{{ $initial }}</span>
@endif
