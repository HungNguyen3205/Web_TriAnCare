<x-layouts.auth title="Đăng ký" heading="Tạo tài khoản" lead="Miễn phí với gói Cơ bản. Bạn có thể mời người thân sau.">
    <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
        @csrf
        <x-ui.field label="Họ và tên" name="name" required>
            <input class="input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
        </x-ui.field>
        <x-ui.field label="Email hoặc số điện thoại" name="identifier" hint="Dùng để đăng nhập và nhận mã xác thực." required>
            <input class="input" id="identifier" name="identifier" value="{{ old('identifier') }}" autocomplete="username" required>
        </x-ui.field>
        <x-ui.field label="Mật khẩu" name="password" hint="Tối thiểu 8 ký tự, gồm chữ và số." required>
            <input class="input" id="password" name="password" type="password" autocomplete="new-password" required>
        </x-ui.field>
        <x-ui.field label="Nhập lại mật khẩu" name="password_confirmation" required>
            <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </x-ui.field>
        <label class="flex items-start gap-3">
            <input type="checkbox" name="terms" value="1" class="check mt-1" required>
            <span>Tôi đồng ý với <a class="link" href="{{ route('public.terms') }}" target="_blank">Điều khoản sử dụng</a> và <a class="link" href="{{ route('public.privacy') }}" target="_blank">Chính sách quyền riêng tư</a>.</span>
        </label>
        @error('terms') <p class="error-text">{{ $message }}</p> @enderror
        <button class="btn btn-primary btn-lg btn-block">Tiếp tục</button>
    </form>
    <p class="mt-8 text-center">Đã có tài khoản? <a class="link" href="{{ route('login') }}">Đăng nhập</a></p>
</x-layouts.auth>
