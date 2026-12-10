@php
    $scopeConfig = config('danava.scopes');
    $name = $grant->granteeUser?->name ?? $grant->granteeOrganization?->name ?? 'Không rõ';
    $actions = ['granted' => 'Cấp quyền', 'scopes_changed' => 'Thay đổi quyền', 'revoked' => 'Thu hồi', 'expired' => 'Hết hạn', 'extended' => 'Gia hạn'];
    $isSelf = $grant->grantee_user_id === auth()->id();
@endphp
<x-layouts.app title="Chi tiết quyền" :back="route('app.family.index')">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="card card-pad flex flex-wrap items-center gap-4">
            <x-ui.avatar :name="$name" size="lg" />
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold">{{ $name }}</h1>
                <p class="text-ink-soft">{{ $grant->relationship ?: 'Được chia sẻ' }} · hồ sơ {{ $profile->displayName() }}</p>
                <p class="text-sm text-ink-soft">Cấp bởi {{ $grant->grantedByUser?->name ?? '—' }} lúc {{ fmt_time($grant->granted_at) }} · phiên bản đồng ý {{ $grant->consent_version }}</p>
            </div>
            @if ($grant->status === 'active')
                <span class="badge badge-success"><x-icon name="circle-check" class="size-4" /> Đang hiệu lực</span>
            @else
                <span class="badge badge-neutral">{{ $grant->status === 'revoked' ? 'Đã thu hồi' : 'Hết hạn' }}</span>
            @endif
        </section>

        <form method="POST" action="{{ route('app.family.grants.update', $grant) }}" class="card card-pad space-y-5">
            @csrf @method('PUT')
            <fieldset @disabled(! $canManage || $grant->status !== 'active')>
                <legend class="section-title mb-1">Phạm vi được phép</legend>
                <p class="hint mb-4">{{ $canManage ? 'Bật/tắt từng quyền. Thay đổi có hiệu lực ngay.' : 'Chỉ chủ hồ sơ hoặc người đại diện mới thay đổi được.' }}</p>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    @foreach ($scopeConfig as $scope => $meta)
                        @php $has = in_array($scope, $scopes, true); $allowed = $has || ($grantable[$scope] ?? false); @endphp
                        <label class="choice {{ $allowed ? '' : 'opacity-60' }}">
                            <input type="checkbox" name="scopes[]" value="{{ $scope }}" class="check" @checked($has) @disabled(! $allowed)>
                            <span><span class="font-semibold">{{ $meta['label'] }}</span>
                                @if ($meta['sensitive'])<span class="badge badge-warning ml-1 px-2 py-0.5 text-xs">Nhạy cảm</span>@endif
                                <br><span class="text-sm text-ink-soft">{{ $meta['hint'] }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('scopes') <p class="error-text mt-2">{{ $message }}</p> @enderror

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Mối quan hệ" name="relationship">
                        <input class="input" id="relationship" name="relationship" value="{{ old('relationship', $grant->relationship) }}">
                    </x-ui.field>
                    <x-ui.field label="Hết hạn vào" name="expires_at" hint="Để trống nếu không giới hạn.">
                        <input class="input" type="date" id="expires_at" name="expires_at" value="{{ old('expires_at', $grant->expires_at?->toDateString()) }}">
                    </x-ui.field>
                    <x-ui.field label="Thứ tự liên hệ khi có cảnh báo" name="alert_priority" hint="1 là được liên hệ đầu tiên.">
                        <input class="input" type="number" min="1" max="20" id="alert_priority" name="alert_priority" value="{{ old('alert_priority', $grant->alert_priority) }}">
                    </x-ui.field>
                    <label class="choice items-center self-end">
                        <input type="hidden" name="is_primary_recipient" value="0">
                        <input type="checkbox" name="is_primary_recipient" value="1" class="check" @checked($grant->is_primary_recipient)>
                        <span class="font-semibold">Người nhận cảnh báo chính</span>
                    </label>
                </div>
            </fieldset>
            @if ($canManage && $grant->status === 'active')
                <div class="flex justify-end"><button class="btn btn-primary">Lưu thay đổi</button></div>
            @endif
        </form>

        @if ($grant->status === 'active' && ($canManage || $isSelf))
            <section class="card card-pad border-danger/30">
                <h2 class="section-title">{{ $isSelf && ! $canManage ? 'Ngừng theo dõi hồ sơ này' : 'Thu hồi quyền' }}</h2>
                <p class="mt-1 text-ink-soft">Sau khi thu hồi, người này không còn xem được hồ sơ từ lần truy cập kế tiếp; các link chia sẻ họ đã tạo cũng hết hiệu lực. Lịch sử thay đổi vẫn được giữ.</p>
                <form method="POST" action="{{ route('app.family.grants.revoke', $grant) }}" class="mt-4" x-data="confirmSubmit('Xác nhận thu hồi quyền?')" @submit="check">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger-outline"><x-icon name="shield-off" /> {{ $isSelf && ! $canManage ? 'Ngừng theo dõi' : 'Thu hồi quyền' }}</button>
                </form>
            </section>
        @endif

        <section>
            <h2 class="section-title mb-3">Lịch sử đồng ý</h2>
            <ol class="card divide-y divide-line/70">
                @foreach ($events as $event)
                    <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 text-[0.9375rem]">
                        <span><strong>{{ $actions[$event->action] ?? $event->action }}</strong> · {{ $event->actor ?? 'Hệ thống' }}</span>
                        <span class="text-ink-soft">{{ fmt_time($event->created_at) }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</x-layouts.app>
