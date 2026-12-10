@props(['title', 'lead' => null, 'eyebrow' => null])
<div {{ $attributes->class('mb-6 flex flex-wrap items-end justify-between gap-4') }}>
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="eyebrow mb-1">{{ $eyebrow }}</p>
        @endif
        <h1 class="page-title">{{ $title }}</h1>
        @if ($lead)
            <p class="mt-1.5 max-w-2xl text-ink-soft">{{ $lead }}</p>
        @endif
    </div>
    @if (trim($slot))
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
</div>
