<x-layouts.auth title="Khôi phục tài khoản" heading="Khôi phục tài khoản" lead="Nhập email hoặc số điện thoại đã đăng ký để nhận mã đặt lại mật khẩu.">
    <form method="POST" action="{{ route('password.recover.store') }}" class="space-y-5">
        @csrf
        <x-ui.field label="Email hoặc số điện thoại" name="identifier" required>
            <input class="input" id="identifier" name="identifier" value="{{ old('identifier') }}" autocomplete="username" required autofocus>
        </x-ui.field>
        <button class="btn btn-primary btn-lg btn-block">Gửi mã</button>
    </form>
    <p class="mt-6 text-center"><a class="link" href="{{ route('login') }}">Quay lại đăng nhập</a></p>
</x-layouts.auth>
