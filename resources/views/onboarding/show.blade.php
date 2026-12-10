<x-layouts.base title="Bắt đầu">
    <x-demo.ribbon />
    <div class="mx-auto flex min-h-dvh max-w-2xl flex-col px-5 py-6" x-data="onboarding({ step: {{ $errors->any() ? 2 : 0 }}, purpose: '{{ old('purpose', 'caregiver') }}', font: '{{ old('font_scale', 'normal') }}', userName: @js($user->name) })">
        <header class="flex items-center justify-between">
            <x-brand.logo />
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-ghost btn-sm">Đăng xuất</button></form>
        </header>

        <div class="mt-6 flex gap-2" aria-hidden="true">
            <template x-for="i in 4"><span class="h-1.5 flex-1 rounded-full transition-colors" :class="i - 1 <= step ? 'bg-brand' : 'bg-line'"></span></template>
        </div>
        <p class="sr-only" aria-live="polite" x-text="'Bước ' + (step + 1) + ' trên 4'"></p>

        <form method="POST" action="{{ route('onboarding.store') }}" class="flex flex-1 flex-col" id="main">
            @csrf
            <x-ui.flash />

            {{-- Bước 1: lợi ích + ngôn ngữ --}}
            <section x-show="step === 0" class="flex flex-1 flex-col">
                <h1 class="mt-8 text-3xl font-bold">Xin chào {{ $user->firstName() }}, <span class="text-gradient">{{ brand('tagline') }}</span></h1>
                <ul class="mt-8 space-y-4">
                    @foreach ([
                        ['heart-handshake', 'Chăm sóc người thân từ xa', 'Cả gia đình cùng theo dõi và phối hợp, mỗi người một phần quyền rõ ràng.'],
                        ['chart-line', 'Hiểu dữ liệu, giữ nếp chăm sóc', 'Chỉ số, lịch thuốc và lịch hẹn ở một nơi, luôn kèm nguồn và thời điểm đo.'],
                        ['phone-call', 'Liên lạc và phối hợp khi cần', 'Nút SOS và danh sách người hỗ trợ theo thứ tự bạn thiết lập.'],
                    ] as [$icon, $title, $text])
                        <li class="card card-pad flex gap-4">
                            <span class="icon-tile"><x-icon :name="$icon" class="size-6" /></span>
                            <div><p class="font-semibold">{{ $title }}</p><p class="text-ink-soft">{{ $text }}</p></div>
                        </li>
                    @endforeach
                </ul>
                <fieldset class="mt-8">
                    <legend class="label mb-2">Ngôn ngữ / Language</legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="choice items-center"><input type="radio" name="locale" value="vi" class="check rounded-full" @checked(old('locale', $user->locale) === 'vi')> <span class="font-semibold">Tiếng Việt</span></label>
                        <label class="choice items-center"><input type="radio" name="locale" value="en" class="check rounded-full" @checked(old('locale', $user->locale) === 'en')> <span class="font-semibold">English</span></label>
                    </div>
                    <p class="hint mt-2">Bản tiếng Anh đang được hoàn thiện; một số màn hình vẫn hiển thị tiếng Việt.</p>
                </fieldset>
            </section>

            {{-- Bước 2: mục đích --}}
            <section x-show="step === 1" x-cloak class="flex flex-1 flex-col">
                <h2 class="mt-8 text-3xl font-bold">Bạn dùng {{ brand('product_name') }} để làm gì?</h2>
                <p class="mt-2 text-ink-soft">Bạn có thể vừa tự chăm sóc vừa chăm sóc người thân — chọn việc chính trước.</p>
                <div class="mt-6 space-y-3">
                    @foreach ([
                        ['caregiver', 'users', 'Tôi chăm sóc người thân', 'Theo dõi cha mẹ, ông bà và phối hợp cùng gia đình.'],
                        ['self', 'heart-pulse', 'Tôi chăm sóc bản thân', 'Tự quản lý chỉ số, thuốc, lịch hẹn và người hỗ trợ.'],
                        ['doctor', 'stethoscope', 'Tôi là bác sĩ', 'Theo dõi người được phân công; cần xác minh chuyên môn.'],
                    ] as [$value, $icon, $title, $text])
                        <label class="choice items-center">
                            <input type="radio" name="purpose" value="{{ $value }}" class="sr-only" x-model="purpose">
                            <span class="icon-tile"><x-icon :name="$icon" class="size-6" /></span>
                            <span class="flex-1"><span class="block font-semibold">{{ $title }}</span><span class="block text-ink-soft">{{ $text }}</span></span>
                            <span x-show="purpose === '{{ $value }}'"><x-icon name="circle-check" class="size-6 text-brand" /></span>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Bước 3: hồ sơ tối thiểu --}}
            <section x-show="step === 2" x-cloak class="flex flex-1 flex-col">
                <template x-if="purpose !== 'doctor'">
                    <div>
                        <h2 class="mt-8 text-3xl font-bold" x-text="purpose === 'self' ? 'Hồ sơ của bạn' : 'Hồ sơ người được chăm sóc'"></h2>
                        <p class="mt-2 text-ink-soft">Chỉ cần thông tin tối thiểu. Bạn bổ sung bệnh sử, thuốc và tài liệu sau.</p>
                        <div class="mt-6 space-y-5">
                            <x-ui.field label="Họ và tên" name="full_name" required>
                                <input class="input" id="full_name" name="full_name" value="{{ old('full_name') }}" x-init="if (purpose === 'self' && !$el.value) $el.value = userName" autocomplete="off">
                            </x-ui.field>
                            <x-ui.field label="Cách xưng hô mong muốn" name="preferred_name" hint="Ví dụ: Mẹ, Bà Hoa, Bác Bình. Dùng trong lời chào và nhắc nhở.">
                                <input class="input" id="preferred_name" name="preferred_name" value="{{ old('preferred_name') }}">
                            </x-ui.field>
                            <x-ui.field label="Ngày sinh" name="date_of_birth" hint="Không bắt buộc.">
                                <input class="input" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" max="{{ now()->subDay()->toDateString() }}">
                            </x-ui.field>
                            <div class="card-rose flex gap-3 p-4" x-show="purpose === 'caregiver'">
                                <x-icon name="shield-check" class="mt-0.5 size-5 text-brand" />
                                <p class="text-[0.9375rem]">Hồ sơ do bạn tạo hộ sẽ ở trạng thái <strong>chờ xác nhận đại diện</strong>. Người thân có thể tự xác nhận khi có tài khoản; trước đó bạn chưa thể xuất dữ liệu hay chia sẻ vị trí của họ.</p>
                            </div>
                        </div>
                    </div>
                </template>
                <template x-if="purpose === 'doctor'">
                    <div>
                        <h2 class="mt-8 text-3xl font-bold">Dành cho bác sĩ</h2>
                        <div class="card card-pad mt-6 space-y-3">
                            <p>Để bảo vệ người dùng, cổng bác sĩ chỉ mở sau khi hồ sơ chuyên môn được <strong>xác minh</strong> và bạn được một tổ chức phân công.</p>
                            <p class="text-ink-soft">Sau bước này bạn có thể gửi hồ sơ xác minh trong mục Cá nhân. Bạn vẫn dùng được ứng dụng như một người dùng thông thường.</p>
                        </div>
                    </div>
                </template>
            </section>

            {{-- Bước 4: cỡ chữ, liên hệ hỗ trợ, thiết bị --}}
            <section x-show="step === 3" x-cloak class="flex flex-1 flex-col">
                <h2 class="mt-8 text-3xl font-bold">Thiết lập cho dễ dùng</h2>
                <fieldset class="mt-6">
                    <legend class="label mb-2">Cỡ chữ</legend>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach (['normal' => ['Vừa', 'text-base'], 'large' => ['Lớn', 'text-xl'], 'xlarge' => ['Rất lớn', 'text-2xl']] as $value => [$label, $size])
                            <label class="choice flex-col items-center text-center">
                                <input type="radio" name="font_scale" value="{{ $value }}" class="sr-only" x-model="font">
                                <span class="{{ $size }} font-bold">Aa</span>
                                <span class="font-semibold">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="mt-6 space-y-5" x-show="purpose !== 'doctor'">
                    <p class="label">Liên hệ hỗ trợ khi cần <span class="font-normal text-ink-soft">(không bắt buộc)</span></p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.field label="Tên người liên hệ" name="emergency_name">
                            <input class="input" id="emergency_name" name="emergency_name" value="{{ old('emergency_name') }}">
                        </x-ui.field>
                        <x-ui.field label="Số điện thoại" name="emergency_phone">
                            <input class="input" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}" inputmode="tel">
                        </x-ui.field>
                    </div>
                </div>

                <div class="card card-pad mt-6 flex gap-4">
                    <span class="icon-tile"><x-icon name="watch" class="size-6" /></span>
                    <div>
                        <p class="font-semibold">Kết nối thiết bị — làm sau cũng được</p>
                        <p class="text-ink-soft">Bạn có thể nhập chỉ số bằng tay ngay hôm nay. Khi thêm thiết bị, ứng dụng sẽ giải thích từng quyền (thông báo, camera quét mã, Bluetooth…) đúng lúc cần dùng và bạn luôn có thể từ chối.</p>
                    </div>
                </div>
            </section>

            <div class="safe-bottom sticky bottom-0 mt-8 flex gap-3 bg-canvas py-4">
                <button type="button" class="btn btn-secondary" x-show="step > 0" @click="step--">Quay lại</button>
                <button type="button" class="btn btn-primary btn-lg flex-1" x-show="step < 3" @click="next()">Tiếp tục</button>
                <button type="submit" class="btn btn-primary btn-lg flex-1" x-show="step === 3" x-cloak>Hoàn tất</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('onboarding', (initial) => ({
                    ...initial,
                    next() {
                        if (this.step === 2 && this.purpose !== 'doctor') {
                            const name = document.getElementById('full_name');
                            if (name && name.value.trim().length < 2) { name.focus(); name.setAttribute('aria-invalid', 'true'); return; }
                        }
                        this.step++;
                        window.scrollTo({ top: 0 });
                    },
                    init() {
                        this.$watch('font', (value) => {
                            document.documentElement.classList.remove('fs-large', 'fs-xlarge');
                            if (value !== 'normal') document.documentElement.classList.add('fs-' + value);
                        });
                    },
                }));
            });
        </script>
    @endpush
</x-layouts.base>
