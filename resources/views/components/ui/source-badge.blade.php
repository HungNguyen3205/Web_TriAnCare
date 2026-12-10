@props(['source', 'demo' => false])
{{-- Nhãn nguồn dữ liệu: Thiết bị / Nhập tay / Nhập từ nền tảng / Mô phỏng --}}
@php
    $map = [
        'device' => ['Thiết bị', 'watch', 'badge-info'],
        'manual' => ['Nhập tay', 'pencil-line', 'badge-neutral'],
        'platform_import' => ['Nhập từ nền tảng', 'cloud-download', 'badge-neutral'],
        'simulator' => ['Mô phỏng', 'flask-conical', 'badge-demo'],
    ];
    [$label, $icon, $class] = $map[$source] ?? ['Không rõ nguồn', 'circle-help', 'badge-neutral'];
@endphp
<span {{ $attributes->class(['badge', $class]) }}><x-icon :name="$icon" class="size-4" /> {{ $label }}</span>
@if ($demo && $source !== 'simulator')
    <span class="badge badge-demo"><x-icon name="flask-conical" class="size-4" /> Demo</span>
@endif
