@props(['profile' => null, 'profiles' => collect(), 'variant' => 'sidebar'])
@php $user = auth()->user(); @endphp
{{-- "Đang xem hồ sơ của ai?" — luôn hiển thị rõ ngữ cảnh hồ sơ đang hoạt động. --}}
<div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true"
            class="flex w-full items-center gap-3 rounded-2xl border border-line bg-canvas px-3 py-2.5 text-left transition hover:border-rose-line">
        @if ($profile)
            <x-ui.avatar :name="$profile->full_name" :tone="$profile->avatar_tone" size="md" />
            <span class="min-w-0 flex-1">
                <span class="block text-xs font-semibold text-ink-soft">Đang xem hồ sơ</span>
                <span class="block truncate font-semibold">{{ $profile->displayName() }}</span>
            </span>
        @else
            <span class="icon-tile"><x-icon name="user-plus" /></span>
            <span class="min-w-0 flex-1 font-semibold">Chưa có hồ sơ</span>
        @endif
        <x-icon name="chevrons-up-down" class="size-4 text-ink-soft" />
    </button>

    <div x-cloak x-show="open" x-transition.opacity @click.outside="open = false"
         class="absolute inset-x-0 z-50 mt-2 rounded-2xl border border-line bg-surface p-2 shadow-xl" role="menu">
        @foreach ($profiles as $item)
            <form method="POST" action="{{ route('app.profiles.switch', $item) }}">
                @csrf
                <button type="submit" role="menuitem"
                        class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-left hover:bg-rose-tint {{ $profile?->id === $item->id ? 'bg-rose-tint' : '' }}">
                    <x-ui.avatar :name="$item->full_name" :tone="$item->avatar_tone" size="sm" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-semibold">{{ $item->displayName() }}</span>
                        <span class="block truncate text-sm text-ink-soft">{{ care_access()->relationship($user, $item) ?? 'Hồ sơ được chia sẻ' }}@if ($item->age()) · {{ $item->age() }} tuổi @endif</span>
                    </span>
                    @if ($profile?->id === $item->id)
                        <x-icon name="check" class="size-5 text-brand" label="Đang chọn" />
                    @endif
                </button>
            </form>
        @endforeach
        <a href="{{ route('app.profiles.create') }}" class="mt-1 flex items-center gap-3 rounded-xl border-t border-line px-2.5 py-3 font-semibold text-brand-hover no-underline hover:bg-rose-tint" role="menuitem">
            <x-icon name="plus" /> Thêm hồ sơ chăm sóc
        </a>
    </div>
</div>
