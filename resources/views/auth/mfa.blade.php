<x-layouts.auth title="Xác thực hai lớp" heading="Nhập mã xác thực hai lớp" lead="Mở ứng dụng xác thực trên điện thoại và nhập mã 6 số.">
    <form method="POST" action="{{ route('mfa.verify') }}" class="space-y-5">
        @csrf
        <x-ui.field label="Mã 6 số" name="code" required>
            <input class="input num text-center text-2xl tracking-[0.5em]" id="code" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required autofocus>
        </x-ui.field>
        <button class="btn btn-primary btn-lg btn-block">Xác nhận</button>
    </form>
</x-layouts.auth>
