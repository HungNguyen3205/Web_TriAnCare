@if (demo_enabled())
    {{-- Chỉ tồn tại ở môi trường demo. Không render ở production. --}}
    <div class="bg-charcoal text-white" x-data="{ open: false }">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-4 gap-y-1 px-4 py-1.5 text-sm">
            <span class="inline-flex items-center gap-1.5 font-semibold"><x-icon name="flask-conical" class="size-4" /> Môi trường DEMO</span>
            <span class="hidden text-white/70 sm:inline">Dữ liệu mô phỏng, không phải người thật. Không gửi SMS/cuộc gọi thật.</span>
            <button type="button" class="ml-auto inline-flex min-h-9 items-center gap-1 rounded-full bg-white/10 px-3 font-semibold hover:bg-white/20" @click="open = !open" :aria-expanded="open">
                Đổi vai trò demo <x-icon name="chevron-down" class="size-4" />
            </button>
        </div>
        <div x-cloak x-show="open" x-transition class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-wrap gap-2 px-4 py-3">
                @foreach (\App\Support\Demo::PERSONAS as $key => [$email, $label])
                    <form method="POST" action="{{ route('demo.switch', $key) }}">
                        @csrf
                        <button class="inline-flex min-h-10 items-center rounded-full border border-white/25 px-4 text-sm font-semibold hover:bg-white hover:text-charcoal {{ auth()->user()?->email === $email ? 'bg-white text-charcoal' : '' }}">{{ $label }}</button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endif
