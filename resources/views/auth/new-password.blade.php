<x-layouts.auth title="Đặt mật khẩu mới" heading="Đặt mật khẩu mới" lead="Sau khi đổi, các phiên đăng nhập khác sẽ bị đăng xuất.">
    <form method="POST" action="{{ route('password.new.store') }}" class="space-y-5">
        @csrf
        <x-ui.field label="Mật khẩu mới" name="password" hint="Tối thiểu 8 ký tự, gồm chữ và số." required>
            <input class="input" id="password" name="password" type="password" autocomplete="new-password" required autofocus>
        </x-ui.field>
        <x-ui.field label="Nhập lại mật khẩu" name="password_confirmation" required>
            <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </x-ui.field>
        <button class="btn btn-primary btn-lg btn-block">Lưu mật khẩu</button>
    </form>
</x-layouts.auth>
