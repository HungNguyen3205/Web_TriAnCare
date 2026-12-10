@props(['href', 'icon' => null, 'active' => false])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   {{ $attributes->class([
       'flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-[0.9375rem] font-semibold no-underline transition',
       'bg-rose-tint text-brand-hover' => $active,
       'text-ink-soft hover:bg-black/5 hover:text-ink' => ! $active,
   ]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="size-5" />
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
