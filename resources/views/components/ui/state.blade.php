@props(['type' => 'empty', 'title' => null, 'icon' => null, 'compact' => false])
{{-- Trạng thái trung thực: empty | error | offline | denied | disconnected | syncing | stale | not-configured | success --}}
@php
    $presets = [
        'empty' => ['inbox', 'Chưa có dữ liệu', 'bg-black/5 text-ink-soft'],
        'error' => ['circle-x', 'Đã có lỗi xảy ra', 'bg-danger-tint text-danger'],
        'offline' => ['wifi-off', 'Đang mất kết nối', 'bg-black/5 text-ink-soft'],
        'denied' => ['lock', 'Bạn chưa có quyền xem phần này', 'bg-warning-tint text-warning'],
        'disconnected' => ['unplug', 'Thiết bị đang mất kết nối', 'bg-warning-tint text-warning'],
        'syncing' => ['refresh-cw', 'Đang đồng bộ', 'bg-info-tint text-info'],
        'stale' => ['clock-alert', 'Dữ liệu đã cũ', 'bg-warning-tint text-warning'],
        'not-configured' => ['plug', 'Chưa cấu hình', 'bg-black/5 text-ink-soft'],
        'success' => ['circle-check', 'Hoàn tất', 'bg-success-tint text-success'],
    ];
    [$defaultIcon, $defaultTitle, $tone] = $presets[$type] ?? $presets['empty'];
@endphp
<div {{ $attributes->class(['flex flex-col items-center text-center', $compact ? 'gap-2 px-4 py-6' : 'gap-3 px-6 py-10']) }}
     role="{{ $type === 'error' ? 'alert' : 'status' }}">
    <span class="inline-flex {{ $compact ? 'size-11' : 'size-14' }} items-center justify-center rounded-full {{ $tone }}">
        <x-icon :name="$icon ?? $defaultIcon" class="{{ $compact ? 'size-5' : 'size-7' }} {{ $type === 'syncing' ? 'animate-sync' : '' }}" />
    </span>
    <p class="{{ $compact ? 'text-base' : 'text-lg' }} font-semibold">{{ $title ?? $defaultTitle }}</p>
    @if (trim($slot))
        <div class="max-w-md text-ink-soft">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="mt-2 flex flex-wrap justify-center gap-3">{{ $actions }}</div>
    @endisset
</div>
