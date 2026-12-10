@props(['label', 'name', 'hint' => null, 'required' => false])
{{-- Bọc label + control + gợi ý + lỗi. Control đặt trong slot, dùng id="{{ $name }}". --}}
<div {{ $attributes->class('field') }}>
    <label class="label" for="{{ $name }}">{{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
    {{ $slot }}
    @if ($hint)
        <p class="hint" id="{{ $name }}-hint">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="error-text" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
