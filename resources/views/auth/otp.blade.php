<x-layouts.auth title="Nhập mã xác thực" heading="Nhập mã xác thực" :lead="'Mã 6 số đã được gửi tới '.mask_contact($flow['identifier']).'.'">
    @if (demo_enabled() && session('demo_otp'))
        <div class="mb-5 rounded-2xl border border-dashed border-magenta-deep/50 bg-white p-4">
            <span class="badge badge-demo"><x-icon name="flask-conical" class="size-4" /> DEMO</span>
            <p class="mt-2">Môi trường demo không gửi tin nhắn/email thật. Mã mô phỏng: <strong class="num text-xl tracking-widest">{{ session('demo_otp') }}</strong></p>
        </div>
    @endif
    <form method="POST" action="{{ route('otp.verify') }}" class="space-y-5">
        @csrf
        <x-ui.field label="Mã xác thực" name="code" required>
            <input class="input num text-center text-2xl tracking-[0.5em]" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus @error('code') aria-invalid="true" @enderror>
        </x-ui.field>
        <button class="btn btn-primary btn-lg btn-block">Xác nhận</button>
    </form>
    <form method="POST" action="{{ route('otp.resend') }}" class="mt-4 text-center">
        @csrf
        <button class="btn btn-ghost">Gửi lại mã</button>
    </form>
    <p class="mt-4 text-center"><a class="link" href="{{ route('login') }}">Quay lại đăng nhập</a></p>
</x-layouts.auth>
