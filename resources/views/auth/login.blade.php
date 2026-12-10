<x-layouts.auth title="Đăng nhập" heading="Chào mừng trở lại" lead="Đăng nhập để tiếp tục chăm sóc người thân.">
    @if (session('clear_client_state'))
        <script>window.addEventListener('load', () => { try { caches?.keys().then(keys => keys.filter(k => k.startsWith('danava-private')).forEach(k => caches.delete(k))); sessionStorage.clear(); } catch (e) {} });</script>
    @endif
    <div x-data="{ mode: '{{ old('mode', 'password') }}' }">
        <div class="tabs mb-6" role="tablist">
            <button type="button" role="tab" class="tab flex-1 justify-center" :class="mode === 'password' && 'tab-active'" :aria-selected="mode === 'password'" @click="mode = 'password'">Mật khẩu</button>
            <button type="button" role="tab" class="tab flex-1 justify-center" :class="mode === 'otp' && 'tab-active'" :aria-selected="mode === 'otp'" @click="mode = 'otp'">Mã xác thực (OTP)</button>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5" x-show="mode === 'password'">
            @csrf
            <input type="hidden" name="mode" value="password">
            <x-ui.field label="Email hoặc số điện thoại" name="identifier" required>
                <input class="input" id="identifier" name="identifier" value="{{ old('identifier') }}" autocomplete="username" inputmode="email" required autofocus @error('identifier') aria-invalid="true" @enderror>
            </x-ui.field>
            <x-ui.field label="Mật khẩu" name="password" required>
                <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
            </x-ui.field>
            <div class="flex items-center justify-between gap-4">
                <label class="flex min-h-12 items-center gap-2.5"><input type="checkbox" name="remember" value="1" class="check"> Ghi nhớ thiết bị này</label>
                <a class="link" href="{{ route('password.recover') }}">Quên mật khẩu?</a>
            </div>
            <button class="btn btn-primary btn-lg btn-block">Đăng nhập</button>
        </form>

        <form method="POST" action="{{ route('login.otp') }}" class="space-y-5" x-show="mode === 'otp'" x-cloak>
            @csrf
            <input type="hidden" name="mode" value="otp">
            <x-ui.field label="Email hoặc số điện thoại" name="identifier" hint="Chúng tôi gửi mã 6 số, có hiệu lực trong 5 phút." required>
                <input class="input" id="identifier-otp" name="identifier" value="{{ old('identifier') }}" autocomplete="username" required>
            </x-ui.field>
            <button class="btn btn-primary btn-lg btn-block">Gửi mã xác thực</button>
        </form>
    </div>

    <p class="mt-8 text-center">Chưa có tài khoản? <a class="link" href="{{ route('register') }}">Đăng ký miễn phí</a></p>
    <p class="mt-3 text-center text-sm">
        <a class="link" href="{{ route('locale.set', 'vi') }}">Tiếng Việt</a> · <a class="link" href="{{ route('locale.set', 'en') }}">English</a>
    </p>
</x-layouts.auth>
