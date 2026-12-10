<x-layouts.app title="Xác thực hai lớp" :back="route('app.settings.index')">
    <div class="mx-auto max-w-xl">
        <x-ui.page-header title="Xác thực hai lớp" lead="Thêm một lớp bảo vệ bằng mã từ ứng dụng xác thực (Google Authenticator, Authy…)." />
        @if ($user->mfa_confirmed_at)
            <div class="card card-pad space-y-4">
                <p class="badge badge-success"><x-icon name="shield-check" class="size-4" /> Đang bật từ {{ fmt_time($user->mfa_confirmed_at, 'd/m/Y') }}</p>
                <form method="POST" action="{{ route('account.mfa.disable') }}" class="space-y-4">
                    @csrf @method('DELETE')
                    <x-ui.field label="Nhập mã hiện tại để tắt" name="code"><input class="input num" id="code" name="code" inputmode="numeric" maxlength="6" required></x-ui.field>
                    <button class="btn btn-danger-outline">Tắt xác thực hai lớp</button>
                </form>
            </div>
        @else
            <div class="card card-pad space-y-4">
                <p>1. Quét mã bằng ứng dụng xác thực, hoặc nhập khóa thủ công.</p>
                <div class="inline-block rounded-2xl border border-line bg-white p-3">{!! $qr !!}</div>
                <p class="num rounded-xl bg-canvas px-4 py-3 font-semibold tracking-widest break-all">{{ trim(chunk_split($secret, 4, ' ')) }}</p>
                <form method="POST" action="{{ route('account.mfa.enable') }}" class="space-y-4">
                    @csrf
                    <x-ui.field label="2. Nhập mã 6 số ứng dụng hiển thị" name="code"><input class="input num" id="code" name="code" inputmode="numeric" maxlength="6" required autofocus></x-ui.field>
                    <button class="btn btn-primary">Bật xác thực hai lớp</button>
                </form>
            </div>
        @endif
    </div>
</x-layouts.app>
