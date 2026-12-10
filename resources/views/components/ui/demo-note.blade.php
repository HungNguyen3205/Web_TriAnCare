{{-- Ghi chú "Dữ liệu minh họa" cho vùng đang hiển thị dữ liệu mô phỏng. --}}
<p {{ $attributes->class('inline-flex items-center gap-1.5 text-sm text-ink-soft') }}>
    <x-icon name="info" class="size-4" /> {{ trim($slot) ?: 'Dữ liệu minh họa (mô phỏng), không phải số đo thật.' }}
</p>
