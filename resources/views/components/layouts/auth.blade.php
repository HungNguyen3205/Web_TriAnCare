@props(['title' => null, 'heading' => null, 'lead' => null])
<x-layouts.base :title="$title">
    <x-demo.ribbon />
    <div class="grid min-h-dvh lg:grid-cols-[1.05fr_1fr]">
        {{-- Khối kể chuyện thương hiệu (desktop) --}}
        <div class="brand-gradient relative hidden overflow-hidden p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ route('home') }}" class="no-underline"><x-brand.logo tone="dark" size="lg" /></a>
            <div class="relative z-10 max-w-md">
                <p class="text-4xl leading-tight font-bold">{{ brand('tagline') }}</p>
                <ul class="mt-8 space-y-4 text-lg text-white/90">
                    <li class="flex gap-3"><x-icon name="heart-handshake" class="mt-1 size-6" /> Chăm sóc người thân từ xa, cùng cả gia đình.</li>
                    <li class="flex gap-3"><x-icon name="chart-line" class="mt-1 size-6" /> Hiểu dữ liệu và duy trì lịch chăm sóc mỗi ngày.</li>
                    <li class="flex gap-3"><x-icon name="phone-call" class="mt-1 size-6" /> Liên lạc và phối hợp khi cần hỗ trợ.</li>
                </ul>
            </div>
            <p class="relative z-10 text-sm text-white/70">© {{ date('Y') }} {{ brand('company_name') }}</p>
            <div class="pointer-events-none absolute -right-24 -bottom-24 size-96 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute top-24 -right-10 size-52 rounded-full bg-white/10"></div>
        </div>

        <div class="flex flex-col px-5 py-8 sm:px-10">
            <a href="{{ route('home') }}" class="no-underline lg:hidden"><x-brand.logo /></a>
            <main id="main" class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8">
                @if ($heading)
                    <h1 class="text-3xl font-bold">{{ $heading }}</h1>
                @endif
                @if ($lead)
                    <p class="mt-2 text-ink-soft">{{ $lead }}</p>
                @endif
                <div class="mt-6"><x-ui.flash /></div>
                {{ $slot }}
            </main>
            <p class="text-center text-sm text-ink-soft">
                Cần hỗ trợ? <a class="link" href="mailto:{{ brand('support_email') }}">{{ brand('support_email') }}</a> · <a class="link" href="tel:{{ preg_replace('/\s+/', '', brand('support_phone')) }}">{{ brand('support_phone') }}</a>
            </p>
        </div>
    </div>
</x-layouts.base>
