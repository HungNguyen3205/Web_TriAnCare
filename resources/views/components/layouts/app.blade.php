@props(['title' => null, 'back' => null, 'wide' => false])
@php
    $user = auth()->user();
    $profile = current_profile();
    $profiles = care_access()->profiles($user);
    $primary = collect(config($user->elder_mode ? 'navigation.app_elder' : 'navigation.app_primary'))->filter(fn ($i) => Route::has($i[1]));
    $sections = collect(config('navigation.app_sections'))->map(fn ($items) => collect($items)->filter(fn ($i) => Route::has($i[1])))->filter->isNotEmpty();
    $unread = $user->unreadNotifications()->count();
    $areas = collect([
        'doctor' => ['Cổng bác sĩ', 'doctor.dashboard', 'stethoscope'],
        'dispatch' => ['Điều phối', 'dispatch.dashboard', 'siren'],
        'partner' => ['Cổng đối tác', 'partner.dashboard', 'hand-coins'],
        'admin' => ['Quản trị', 'admin.dashboard', 'shield-check'],
    ])->filter(fn ($a, $key) => \App\Http\Middleware\RequireArea::allowed($user, $key) && Route::has($a[1]));
    $sosRoute = Route::has('app.sos.create') ? route('app.sos.create') : null;
@endphp
<x-layouts.base :title="$title">
    <x-demo.ribbon />

    <div class="lg:flex">
        {{-- ============ Sidebar desktop ============ --}}
        <aside class="sticky top-0 hidden h-dvh w-72 shrink-0 flex-col border-r border-line bg-surface lg:flex" aria-label="Điều hướng chính">
            <a href="{{ route('app.dashboard') }}" class="px-6 pt-6 pb-4 no-underline"><x-brand.logo /></a>

            <div class="px-4"><x-app.profile-switcher :profile="$profile" :profiles="$profiles" /></div>

            <nav class="mt-4 flex-1 space-y-6 overflow-y-auto px-4 pb-4">
                <ul class="space-y-1">
                    @foreach ($primary as [$label, $route, $icon, $pattern])
                        <li><x-app.nav-link :href="route($route)" :icon="$icon" :active="request()->routeIs($pattern)">{{ $label }}</x-app.nav-link></li>
                    @endforeach
                </ul>
                @unless ($user->elder_mode)
                    @foreach ($sections as $heading => $items)
                        <div>
                            <p class="px-3 pb-1.5 text-xs font-bold tracking-wider text-ink-soft uppercase">{{ $heading }}</p>
                            <ul class="space-y-1">
                                @foreach ($items as [$label, $route, $icon, $pattern])
                                    <li><x-app.nav-link :href="route($route)" :icon="$icon" :active="request()->routeIs($pattern)">{{ $label }}</x-app.nav-link></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                @endunless
                @if ($areas->isNotEmpty())
                    <div>
                        <p class="px-3 pb-1.5 text-xs font-bold tracking-wider text-ink-soft uppercase">Khu vực làm việc</p>
                        <ul class="space-y-1">
                            @foreach ($areas as [$label, $route, $icon])
                                <li><x-app.nav-link :href="route($route)" :icon="$icon">{{ $label }}</x-app.nav-link></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>

            @if ($sosRoute)
                <div class="border-t border-line p-4">
                    <p class="mb-2 text-sm font-semibold text-ink">Cần trợ giúp?</p>
                    <a href="{{ $sosRoute }}" class="btn btn-sos btn-block"><x-icon name="phone-call" /> SOS</a>
                </div>
            @endif
        </aside>

        <div class="min-w-0 flex-1">
            {{-- ============ Header ============ --}}
            <header class="safe-top sticky top-0 z-40 border-b border-line/70 bg-canvas/90 backdrop-blur">
                <div class="mx-auto flex h-16 items-center gap-3 px-4 {{ $wide ? 'max-w-7xl' : 'max-w-6xl' }} lg:px-8">
                    @if ($back)
                        <a href="{{ $back }}" class="btn btn-ghost btn-icon -ml-2" aria-label="Quay lại"><x-icon name="arrow-left" /></a>
                    @else
                        <a href="{{ route('app.dashboard') }}" class="no-underline lg:hidden" aria-label="{{ brand('product_name') }}"><x-brand.logo size="sm" /></a>
                    @endif
                    <div class="min-w-0 flex-1">
                        @if ($title)
                            <p class="truncate text-lg font-semibold {{ $back ? '' : 'hidden lg:block' }}">{{ $title }}</p>
                        @endif
                    </div>
                    @if ($sosRoute)
                        <a href="{{ $sosRoute }}" class="btn btn-sos btn-sm lg:hidden" aria-label="Gọi trợ giúp SOS"><x-icon name="phone-call" class="size-4" /> SOS</a>
                    @endif
                    @if (Route::has('app.notifications.index'))
                        <a href="{{ route('app.notifications.index') }}" class="btn btn-ghost btn-icon relative" aria-label="Thông báo{{ $unread ? ', '.$unread.' chưa đọc' : '' }}">
                            <x-icon name="bell" class="size-6" />
                            @if ($unread)
                                <span class="absolute top-2 right-2 size-2.5 rounded-full bg-brand ring-2 ring-canvas"></span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ route('app.more') }}" class="btn btn-ghost btn-icon lg:hidden" aria-label="Tất cả dịch vụ"><x-icon name="layout-grid" class="size-6" /></a>
                    <a href="{{ Route::has('app.settings.index') ? route('app.settings.index') : '#' }}" class="hidden no-underline lg:inline-flex" aria-label="Tài khoản của {{ $user->name }}">
                        <x-ui.avatar :name="$user->name" size="md" />
                    </a>
                </div>
            </header>

            <main id="main" class="mx-auto px-4 pt-5 pb-32 {{ $wide ? 'max-w-7xl' : 'max-w-6xl' }} lg:px-8 lg:pt-8 lg:pb-16">
                <x-ui.flash />
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- ============ Bottom nav di động (không hiển thị đồng thời với sidebar) ============ --}}
    <nav class="safe-bottom fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 backdrop-blur lg:hidden" aria-label="Điều hướng chính">
        <ul class="mx-auto flex max-w-lg items-stretch justify-around px-1 pt-1.5">
            @foreach ($primary as [$label, $route, $icon, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <li class="flex-1">
                    <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                       class="mx-auto flex min-h-14 max-w-24 flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-[0.8125rem] font-semibold no-underline transition {{ $active ? 'bg-rose-tint text-brand-hover' : 'text-ink-soft hover:text-ink' }}">
                        <x-icon :name="$icon" class="size-6" />
                        <span>{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</x-layouts.base>
