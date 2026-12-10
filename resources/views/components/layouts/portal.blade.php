@props(['area', 'title' => null, 'back' => null])
@php
    $user = auth()->user();
    $meta = [
        'doctor' => ['Cổng bác sĩ', 'stethoscope'],
        'dispatch' => ['Điều phối', 'siren'],
        'partner' => ['Cổng đối tác', 'hand-coins'],
        'admin' => ['Quản trị', 'shield-check'],
    ][$area];
    $raw = config("navigation.{$area}");
    // Admin có nhóm + permission; các cổng khác là danh sách phẳng.
    $groups = $area === 'admin'
        ? collect($raw)->map(fn ($items) => collect($items)->filter(fn ($i) => Route::has($i[1]) && ($i[4] === null || $user->hasPermission($i[4]))))->filter->isNotEmpty()
        : collect(['' => collect($raw)->filter(fn ($i) => Route::has($i[1]))]);
    $org = $user->activeOrganization ?? null;
@endphp
<x-layouts.base :title="$title ? $title.' · '.$meta[0] : $meta[0]">
    <x-demo.ribbon />
    <div class="lg:flex" x-data="{ nav: false }">
        <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-charcoal text-white transition-transform lg:sticky lg:top-0 lg:h-dvh lg:translate-x-0"
               :class="nav && 'translate-x-0'" aria-label="Điều hướng {{ $meta[0] }}">
            <div class="flex items-center justify-between px-5 pt-5 pb-3">
                <a href="{{ route($area.'.dashboard') }}" class="no-underline"><x-brand.logo tone="dark" :sub="$meta[0]" /></a>
                <button type="button" class="btn btn-icon text-white lg:hidden" @click="nav = false" aria-label="Đóng menu"><x-icon name="x" /></button>
            </div>
            @if ($org)
                <p class="mx-5 mb-2 truncate rounded-xl bg-white/10 px-3 py-2 text-sm"><span class="text-white/60">Tổ chức:</span> <span class="font-semibold">{{ $org->name }}</span></p>
            @endif
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-3">
                @foreach ($groups as $heading => $items)
                    <div>
                        @if ($heading)
                            <p class="px-3 pb-1.5 text-xs font-bold tracking-wider text-white/50 uppercase">{{ $heading }}</p>
                        @endif
                        <ul class="space-y-0.5">
                            @foreach ($items as $item)
                                @php $active = request()->routeIs($item[3]); @endphp
                                <li>
                                    <a href="{{ route($item[1]) }}" @if ($active) aria-current="page" @endif
                                       class="flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-[0.9375rem] font-semibold no-underline transition {{ $active ? 'bg-white text-charcoal' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                                        <x-icon :name="$item[2]" class="size-5" /> <span class="truncate">{{ $item[0] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
            <div class="border-t border-white/10 p-3">
                <a href="{{ route('app.dashboard') }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-[0.9375rem] font-semibold text-white/75 no-underline hover:bg-white/10 hover:text-white">
                    <x-icon name="arrow-left-right" class="size-5" /> Về ứng dụng chăm sóc
                </a>
            </div>
        </aside>
        <div x-cloak x-show="nav" class="fixed inset-0 z-40 bg-black/40 lg:hidden" @click="nav = false"></div>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-line/70 bg-canvas/90 backdrop-blur">
                <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 lg:px-8">
                    <button type="button" class="btn btn-ghost btn-icon -ml-2 lg:hidden" @click="nav = true" aria-label="Mở menu"><x-icon name="menu" class="size-6" /></button>
                    @if ($back)
                        <a href="{{ $back }}" class="btn btn-ghost btn-icon -ml-2" aria-label="Quay lại"><x-icon name="arrow-left" /></a>
                    @endif
                    <p class="min-w-0 flex-1 truncate text-lg font-semibold">{{ $title ?? $meta[0] }}</p>
                    <span class="hidden text-sm text-ink-soft sm:inline">{{ $user->name }}</span>
                    <x-ui.avatar :name="$user->name" size="md" tone="charcoal" />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-ghost btn-icon" aria-label="Đăng xuất"><x-icon name="log-out" /></button>
                    </form>
                </div>
            </header>
            <main id="main" class="mx-auto max-w-7xl px-4 pt-6 pb-16 lg:px-8">
                <x-ui.flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.base>
