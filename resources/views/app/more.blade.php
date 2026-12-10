<x-layouts.app title="Tất cả dịch vụ">
    <x-ui.page-header title="Tất cả dịch vụ" :lead="'Mọi phần của '.brand('product_name').' ở một nơi.'" />
    <div class="space-y-8">
        @foreach (config('navigation.app_sections') as $heading => $items)
            @php $items = collect($items)->filter(fn ($i) => Route::has($i[1])); @endphp
            @continue($items->isEmpty())
            <section>
                <h2 class="section-title mb-3">{{ $heading }}</h2>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($items as [$label, $route, $icon])
                        <a href="{{ route($route) }}" class="card card-link flex min-h-28 flex-col justify-between gap-3 p-4 no-underline">
                            <span class="icon-tile"><x-icon :name="$icon" class="size-6" /></span>
                            <span class="font-semibold text-ink">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.app>
