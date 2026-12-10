<x-layouts.app title="Cá nhân">
    <x-ui.page-header title="Cá nhân" lead="Tài khoản, hiển thị, bảo mật và quyền riêng tư." />
    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card card-pad">
            <div class="flex items-center gap-4">
                <x-ui.avatar :name="$user->name" size="lg" />
                <div class="min-w-0"><p class="text-xl font-semibold">{{ $user->name }}</p><p class="truncate text-ink-soft">{{ $user->email ?? phone_display($user->phone) }}</p></div>
            </div>
            <form method="POST" action="{{ route('app.settings.account') }}" class="mt-5 space-y-4">
                @csrf @method('PUT')
                <x-ui.field label="Họ và tên" name="name"><input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required></x-ui.field>
                <button class="btn btn-primary">Lưu</button>
            </form>
        </section>

        <section class="card card-pad">
            <h2 class="section-title">Hiển thị và trợ năng</h2>
            <form method="POST" action="{{ route('app.settings.preferences') }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                <x-ui.field label="Cỡ chữ" name="font_scale">
                    <select class="select" id="font_scale" name="font_scale">
                        @foreach (['normal' => 'Vừa', 'large' => 'Lớn', 'xlarge' => 'Rất lớn'] as $value => $label)
                            <option value="{{ $value }}" @selected($user->font_scale === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <label class="choice items-center"><input type="hidden" name="elder_mode" value="0"><input type="checkbox" name="elder_mode" value="1" class="check" @checked($user->elder_mode)> <span><strong>Chế độ đơn giản cho người cao tuổi</strong><br><span class="text-ink-soft">Ít lựa chọn, nút lớn.</span></span></label>
                <label class="choice items-center"><input type="hidden" name="reduce_motion" value="0"><input type="checkbox" name="reduce_motion" value="1" class="check" @checked($user->reduce_motion)> <span class="font-semibold">Giảm chuyển động</span></label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Ngôn ngữ" name="locale">
                        <select class="select" id="locale" name="locale"><option value="vi" @selected($user->locale === 'vi')>Tiếng Việt</option><option value="en" @selected($user->locale === 'en')>English</option></select>
                    </x-ui.field>
                    <x-ui.field label="Múi giờ" name="timezone"><input class="input" id="timezone" name="timezone" value="{{ old('timezone', $user->timezone) }}"></x-ui.field>
                </div>
                <button class="btn btn-primary">Lưu thiết lập</button>
            </form>
        </section>

        <section class="card card-pad">
            <h2 class="section-title">Bảo mật</h2>
            <form method="POST" action="{{ route('app.settings.password') }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                @if ($user->password)
                    <x-ui.field label="Mật khẩu hiện tại" name="current_password"><input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password"></x-ui.field>
                @endif
                <x-ui.field label="Mật khẩu mới" name="password" hint="Tối thiểu 8 ký tự, gồm chữ và số."><input class="input" type="password" id="password" name="password" autocomplete="new-password"></x-ui.field>
                <x-ui.field label="Nhập lại mật khẩu mới" name="password_confirmation"><input class="input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></x-ui.field>
                <button class="btn btn-secondary">Đổi mật khẩu</button>
            </form>
            <div class="divider mt-5 flex flex-wrap items-center justify-between gap-3 pt-5">
                <div><p class="font-semibold">Xác thực hai lớp</p><p class="text-ink-soft">{{ $user->mfa_confirmed_at ? 'Đang bật' : 'Chưa bật' }}</p></div>
                <a href="{{ route('account.mfa.show') }}" class="btn btn-soft">{{ $user->mfa_confirmed_at ? 'Quản lý' : 'Bật' }}</a>
            </div>
        </section>

        <section class="card">
            <div class="flex items-center justify-between gap-3 px-5 pt-5 sm:px-6">
                <h2 class="section-title">Thiết bị đang đăng nhập</h2>
                <form method="POST" action="{{ route('app.settings.sessions.revoke-all') }}">@csrf @method('DELETE') <button class="btn btn-ghost btn-sm">Đăng xuất nơi khác</button></form>
            </div>
            <ul class="mt-2 divide-y divide-line/70">
                @forelse ($sessions as $session)
                    <li class="flex items-center gap-3 px-5 py-3 sm:px-6">
                        <span class="icon-tile"><x-icon name="monitor-smartphone" /></span>
                        <div class="min-w-0 flex-1"><p class="font-semibold">{{ $session->agent }} @if ($session->current)<span class="badge badge-success ml-1">Phiên này</span>@endif</p><p class="text-sm text-ink-soft">{{ $session->ip }} · {{ fmt_relative($session->last_activity) }}</p></div>
                        @unless ($session->current)
                            <form method="POST" action="{{ route('app.settings.sessions.revoke', $session->id) }}">@csrf @method('DELETE') <button class="btn btn-danger-outline btn-sm">Đăng xuất</button></form>
                        @endunless
                    </li>
                @empty
                    <li><x-ui.state compact title="Không có danh sách phiên">Hệ thống đang không lưu phiên trong cơ sở dữ liệu.</x-ui.state></li>
                @endforelse
            </ul>
        </section>

        <section class="card card-pad lg:col-span-2">
            <h2 class="section-title">Quyền riêng tư và dữ liệu</h2>
            <p class="mt-1 text-ink-soft">Bạn luôn xem được dữ liệu của mình, kể cả khi hết gói dịch vụ.</p>
            @if ($deletion)
                <div class="card-rose mt-4 p-4">
                    <p class="font-semibold">Tài khoản đang chờ xóa — dự kiến {{ fmt_time($deletion->scheduled_for, 'd/m/Y') }}</p>
                    <form method="POST" action="{{ route('app.settings.deletion.cancel') }}" class="mt-3">@csrf @method('DELETE') <button class="btn btn-dark">Hủy yêu cầu xóa</button></form>
                </div>
            @else
                <form method="POST" action="{{ route('app.settings.deletion.request') }}" class="mt-4 space-y-3" x-data="confirmSubmit('Gửi yêu cầu xóa tài khoản?')" @submit="check">
                    @csrf
                    <p class="font-semibold">Xóa tài khoản</p>
                    <p class="text-ink-soft">Sau 7 ngày chờ, hệ thống xóa danh tính, quyền chia sẻ, thiết bị, token và tệp của bạn. Dữ liệu đối soát giao dịch bắt buộc lưu sẽ được giới hạn/ẩn danh; bản sao lưu cũ không xóa được ngay mà hết hạn theo chu kỳ sao lưu.</p>
                    <x-ui.field label="Lý do (không bắt buộc)" name="reason"><input class="input" id="reason" name="reason" maxlength="500"></x-ui.field>
                    <label class="flex items-start gap-3"><input type="checkbox" name="confirm" value="1" class="check mt-1"> <span>Tôi đã hiểu phạm vi xóa nêu trên.</span></label>
                    @error('confirm') <p class="error-text">{{ $message }}</p> @enderror
                    <button class="btn btn-danger-outline">Yêu cầu xóa tài khoản</button>
                </form>
            @endif
        </section>

        <section class="card card-pad lg:col-span-2 flex flex-wrap items-center justify-between gap-4">
            <div><h2 class="section-title">Hỗ trợ</h2><p class="text-ink-soft"><a class="link" href="mailto:{{ brand('support_email') }}">{{ brand('support_email') }}</a> · <a class="link" href="tel:{{ preg_replace('/\s+/', '', brand('support_phone')) }}">{{ brand('support_phone') }}</a></p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-secondary"><x-icon name="log-out" /> Đăng xuất</button></form>
        </section>
    </div>
</x-layouts.app>
