<x-layouts.app title="Chưa có quyền">
    <div class="card mx-auto max-w-xl">
        <x-ui.state type="denied" title="Bạn chưa có quyền xem phần này">
            @if ($scopeLabel ?? null)
                Hồ sơ <strong>{{ $profile->displayName() }}</strong> chưa chia sẻ quyền “{{ $scopeLabel }}” cho bạn.
            @endif
            Bạn có thể nhờ chủ hồ sơ hoặc người đại diện cấp thêm quyền trong mục Gia đình.
            <x-slot:actions>
                <a href="{{ route('app.dashboard') }}" class="btn btn-secondary">Về Tổng quan</a>
                @if (Route::has('app.family.index'))
                    <a href="{{ route('app.family.index') }}" class="btn btn-primary">Xem quyền của tôi</a>
                @endif
            </x-slot:actions>
        </x-ui.state>
    </div>
</x-layouts.app>
