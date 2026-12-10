@php
    $tones = [
        'success' => ['badge-success', 'circle-check', 'border-success/30 bg-success-tint text-success'],
        'status' => ['badge-success', 'circle-check', 'border-success/30 bg-success-tint text-success'],
        'info' => ['badge-info', 'info', 'border-info/30 bg-info-tint text-info'],
        'warning' => ['badge-warning', 'triangle-alert', 'border-warning/30 bg-warning-tint text-warning'],
        'error' => ['badge-danger', 'circle-x', 'border-danger/30 bg-danger-tint text-danger'],
    ];
@endphp
@foreach ($tones as $key => [$badge, $icon, $classes])
    @if (session($key))
        <div role="{{ $key === 'error' ? 'alert' : 'status' }}" class="animate-rise mb-5 flex items-start gap-3 rounded-2xl border px-4 py-3 font-semibold {{ $classes }}">
            <x-icon :name="$icon" class="mt-0.5 size-5" />
            <p class="min-w-0 flex-1 text-ink">{{ session($key) }}</p>
        </div>
    @endif
@endforeach
@if ($errors->any() && ! ($quiet ?? false))
    <div role="alert" class="mb-5 rounded-2xl border border-danger/30 bg-danger-tint px-4 py-3">
        <p class="flex items-center gap-2 font-semibold text-danger"><x-icon name="circle-x" /> Vui lòng kiểm tra lại thông tin</p>
        <ul class="mt-1 list-disc pl-9 text-ink">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
