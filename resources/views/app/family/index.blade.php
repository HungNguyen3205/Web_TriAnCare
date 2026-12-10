@php
    $scopeConfig = config('danava.scopes');
    $viaLabels = ['owner' => 'Chính chủ hồ sơ', 'representative' => 'Người đại diện đã xác nhận', 'representative_pending' => 'Người tạo hồ sơ (chờ xác nhận đại diện)', 'family' => 'Người thân', 'supporter' => 'Người hỗ trợ', 'doctor' => 'Bác sĩ', 'dispatch' => 'Điều phối', 'support' => 'Hỗ trợ DANAVA'];
@endphp
<x-layouts.app title="Gia đình">
    <x-ui.page-header title="Gia đình" lead="Ai đang cùng chăm sóc, mỗi người được xem và làm gì.">
        @if ($profile)
            <a href="{{ route('app.family.contacts') }}" class="btn btn-secondary"><x-icon name="phone-call" /> Liên hệ khẩn cấp</a>
        @endif
        @if ($canManage)
            <button type="button" class="btn btn-primary" x-data @click="$dispatch('open-modal', 'invite')"><x-icon name="user-plus" /> Mời người thân</button>
        @endif
    </x-ui.page-header>

    {{-- Lời mời vừa tạo: token chỉ hiển thị một lần --}}
    @if ($newInvite)
        <section class="card-rose animate-rise mb-6 p-5" aria-labelledby="invite-ready">
            <div class="flex flex-wrap items-start gap-5">
                <div class="rounded-2xl bg-white p-3" aria-label="Mã QR lời mời">{!! $newInvite['qr'] !!}</div>
                <div class="min-w-0 flex-1" x-data="copyText(@js($newInvite['url']))">
                    <h2 id="invite-ready" class="text-lg font-semibold">{{ $newInvite['kind'] === 'owner_claim' ? 'Lời mời nhận hồ sơ đã sẵn sàng' : 'Lời mời đã sẵn sàng' }}</h2>
                    <p class="mt-1 text-ink-soft">Gửi đường dẫn hoặc cho người được mời quét mã. Lời mời dùng một lần, hết hạn lúc {{ fmt_time($newInvite['expires_at']) }}. Mã không chứa thông tin sức khỏe.</p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <input class="input min-w-0 flex-1" readonly value="{{ $newInvite['url'] }}" aria-label="Đường dẫn lời mời" @focus="$el.select()">
                        <button type="button" class="btn btn-dark" @click="copy()"><x-icon name="copy" /> <span x-text="copied ? 'Đã sao chép' : 'Sao chép'"></span></button>
                    </div>
                    @if (in_array($newInvite['channel'], ['phone', 'email'], true))
                        <p class="mt-3 flex items-start gap-2 text-sm text-ink-soft"><x-icon name="info" class="mt-0.5 size-4" /> Hệ thống chưa tự gửi lời mời qua SMS/email. Vui lòng tự gửi đường dẫn này cho người nhận.</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @unless ($profile)
        <div class="card"><x-ui.state title="Chưa có hồ sơ chăm sóc">
            Tạo hồ sơ cho bạn hoặc người thân để bắt đầu mời gia đình cùng chăm sóc.
            <x-slot:actions><a href="{{ route('app.profiles.create') }}" class="btn btn-primary">Tạo hồ sơ</a></x-slot:actions>
        </x-ui.state></div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
            <div class="space-y-6">
                {{-- Ai đang có quyền với hồ sơ đang xem --}}
                <section class="card" aria-labelledby="access-title">
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 pt-5 sm:px-6">
                        <div>
                            <h2 id="access-title" class="section-title">Ai đang có quyền với hồ sơ {{ $profile->displayName() }}</h2>
                            <p class="text-ink-soft">Không có chia sẻ ngầm: mọi người có quyền đều hiện ở đây.</p>
                        </div>
                    </div>
                    <ul class="mt-3 divide-y divide-line/70">
                        @if ($owner)
                            <li class="flex items-center gap-4 px-5 py-4 sm:px-6">
                                <x-ui.avatar :name="$owner->name" />
                                <div class="min-w-0 flex-1"><p class="font-semibold">{{ $owner->name }}</p><p class="text-ink-soft">Chính chủ hồ sơ · toàn quyền</p></div>
                                <span class="badge badge-brand"><x-icon name="shield-check" class="size-4" /> Chủ hồ sơ</span>
                            </li>
                        @elseif ($creator)
                            <li class="flex items-center gap-4 px-5 py-4 sm:px-6">
                                <x-ui.avatar :name="$creator->name" tone="plum" />
                                <div class="min-w-0 flex-1"><p class="font-semibold">{{ $creator->name }}</p><p class="text-ink-soft">Người tạo và quản lý hồ sơ</p></div>
                                @if ($profile->representation_status === 'confirmed_representative')
                                    <span class="badge badge-success"><x-icon name="badge-check" class="size-4" /> Đại diện đã xác nhận</span>
                                @else
                                    <span class="badge badge-warning"><x-icon name="clock" class="size-4" /> Chờ xác nhận đại diện</span>
                                @endif
                            </li>
                        @endif
                        @forelse ($grants as $grant)
                            @php $name = $grant->granteeUser?->name ?? $grant->granteeOrganization?->name ?? 'Không rõ'; @endphp
                            <li class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-4">
                                    <x-ui.avatar :name="$name" :tone="$grant->grantee_type === 'doctor' ? 'charcoal' : ($grant->grantee_type === 'organization' ? 'amber' : 'rose')" />
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold">{{ $name }} @if ($grant->grantee_user_id === auth()->id())<span class="text-ink-soft">(bạn)</span>@endif</p>
                                        <p class="text-ink-soft">{{ $grant->relationship ?? $viaLabels[$grant->grantee_type] ?? 'Được chia sẻ' }}
                                            @if ($grant->expires_at) · hết hạn {{ fmt_time($grant->expires_at, 'd/m/Y') }} @endif</p>
                                    </div>
                                    @if ($grant->is_primary_recipient)
                                        <span class="badge badge-brand hidden sm:inline-flex"><x-icon name="bell-ring" class="size-4" /> Nhận cảnh báo chính</span>
                                    @endif
                                    @if ($canManage || $grant->grantee_user_id === auth()->id())
                                        <a href="{{ route('app.family.grants.show', $grant) }}" class="btn btn-secondary btn-sm">Chi tiết</a>
                                    @endif
                                </div>
                                @if ($canManage || $grant->grantee_user_id === auth()->id())
                                    <ul class="mt-3 flex flex-wrap gap-2 pl-15">
                                        @foreach ($grant->scope_list as $scope)
                                            <li class="badge {{ ($scopeConfig[$scope]['sensitive'] ?? false) ? 'badge-warning' : 'badge-neutral' }}">{{ $scopeConfig[$scope]['label'] ?? $scope }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @empty
                            <li><x-ui.state compact title="Chưa chia sẻ cho ai">Hồ sơ này hiện chỉ có người quản lý ở trên xem được.</x-ui.state></li>
                        @endforelse
                    </ul>
                </section>

                {{-- Lời mời đang chờ --}}
                @if ($canManage && $invitations->isNotEmpty())
                    <section class="card" aria-labelledby="pending-title">
                        <h2 id="pending-title" class="section-title px-5 pt-5 sm:px-6">Lời mời đang chờ</h2>
                        <ul class="mt-2 divide-y divide-line/70">
                            @foreach ($invitations as $invitation)
                                <li class="flex flex-wrap items-center gap-3 px-5 py-4 sm:px-6">
                                    <span class="icon-tile"><x-icon name="mail-open" /></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold">{{ $invitation->scopes === [\App\Modules\Care\Services\ConsentService::OWNER_CLAIM] ? 'Mời nhận hồ sơ (chính chủ)' : ($invitation->relationship ?: 'Người thân') }}</p>
                                        <p class="text-ink-soft">Hết hạn {{ fmt_relative($invitation->expires_at) }} · qua {{ ['link' => 'đường dẫn', 'qr' => 'mã QR', 'phone' => 'số điện thoại', 'email' => 'email'][$invitation->channel] }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('app.family.invitations.revoke', $invitation) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger-outline btn-sm">Thu hồi</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <div class="space-y-6">
                {{-- Quyền của tôi --}}
                <section class="card card-pad" aria-labelledby="mine-title">
                    <h2 id="mine-title" class="section-title">Quyền của tôi</h2>
                    <p class="mt-1 text-ink-soft">{{ $viaLabels[$myVia] ?? 'Được chia sẻ' }}</p>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($scopeConfig as $scope => $meta)
                            @php $has = in_array($scope, $myScopes, true); @endphp
                            <li class="flex items-start gap-3 {{ $has ? '' : 'text-ink-soft' }}">
                                <x-icon :name="$has ? 'circle-check' : 'circle-minus'" class="mt-0.5 size-5 {{ $has ? 'text-success' : 'text-ink-soft/60' }}" />
                                <span>{{ $meta['label'] }} <span class="sr-only">— {{ $has ? 'có quyền' : 'chưa có quyền' }}</span></span>
                            </li>
                        @endforeach
                    </ul>
                    @if ($myVia === 'representative_pending')
                        <a href="{{ route('app.profiles.edit', $profile) }}" class="btn btn-soft btn-block mt-5">Xác nhận tư cách đại diện</a>
                    @endif
                    @if ($myGrant)
                        <a href="{{ route('app.family.grants.show', $myGrant) }}" class="btn btn-secondary btn-block mt-5">Xem chi tiết / ngừng theo dõi</a>
                    @endif
                </section>

                {{-- Nhóm gia đình --}}
                @foreach ($groups as $group)
                    @php $isOwner = $group->owner_user_id === auth()->id(); @endphp
                    <section class="card" aria-labelledby="group-{{ $group->id }}">
                        <div class="flex items-center justify-between gap-3 px-5 pt-5">
                            <h2 id="group-{{ $group->id }}" class="section-title">{{ $group->name }}</h2>
                            <span class="badge badge-neutral">{{ ($memberships[$group->id] ?? collect())->count() }} thành viên</span>
                        </div>
                        <ul class="mt-2 divide-y divide-line/70">
                            @foreach ($memberships[$group->id] ?? [] as $member)
                                <li class="flex items-center gap-3 px-5 py-3" x-data="{ open: false }">
                                    <x-ui.avatar :name="$member->user->name" size="sm" tone="plum" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold">{{ $member->user->name }}</p>
                                        <p class="text-sm text-ink-soft">{{ $member->relationship ?: '—' }} · {{ ['owner' => 'Chủ nhóm', 'admin' => 'Quản lý', 'member' => 'Thành viên'][$member->role] }}</p>
                                    </div>
                                    @if ($isOwner && $member->user_id !== auth()->id())
                                        <div class="relative">
                                            <button type="button" class="btn btn-ghost btn-icon" @click="open = !open" :aria-expanded="open" aria-label="Tùy chọn cho {{ $member->user->name }}"><x-icon name="ellipsis-vertical" /></button>
                                            <form method="POST" action="{{ route('app.family.members.update', $member) }}" x-cloak x-show="open" @click.outside="open = false"
                                                  class="absolute right-0 z-20 mt-1 w-56 rounded-2xl border border-line bg-surface p-1.5 shadow-xl">
                                                @csrf @method('PUT')
                                                <button name="action" value="{{ $member->role === 'admin' ? 'make_member' : 'make_admin' }}" class="block w-full rounded-xl px-3 py-2.5 text-left hover:bg-rose-tint">{{ $member->role === 'admin' ? 'Chuyển thành thành viên' : 'Đặt làm quản lý' }}</button>
                                                <button name="action" value="transfer_owner" class="block w-full rounded-xl px-3 py-2.5 text-left hover:bg-rose-tint" onclick="return confirm('Chuyển vai trò chủ nhóm cho người này?')">Chuyển chủ nhóm</button>
                                                <button name="action" value="remove" class="block w-full rounded-xl px-3 py-2.5 text-left text-danger hover:bg-danger-tint" onclick="return confirm('Gỡ người này khỏi nhóm?')">Gỡ khỏi nhóm</button>
                                            </form>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        @unless ($isOwner)
                            <form method="POST" action="{{ route('app.family.leave', $group) }}" class="border-t border-line p-4" x-data="confirmSubmit('Rời nhóm sẽ thu hồi quyền xem các hồ sơ trong nhóm của bạn. Tiếp tục?')" @submit="check">
                                @csrf
                                <button class="btn btn-ghost btn-sm text-danger"><x-icon name="log-out" class="size-4" /> Rời nhóm</button>
                            </form>
                        @endunless
                    </section>
                @endforeach
            </div>
        </div>

        {{-- Modal mời --}}
        @if ($canManage)
            <x-ui.modal name="invite" title="Mời người thân cùng chăm sóc" max-width="max-w-2xl">
                <form method="POST" action="{{ route('app.family.invite') }}" class="space-y-5" x-data="{ kind: 'share', channel: 'link' }">
                    @csrf
                    <fieldset>
                        <legend class="label mb-2">Loại lời mời</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="choice"><input type="radio" name="kind" value="share" x-model="kind" class="check rounded-full"> <span><strong>Chia sẻ quyền</strong><br><span class="text-ink-soft">Người thân, người hỗ trợ cùng theo dõi.</span></span></label>
                            @if (! $profile->owner_user_id)
                                <label class="choice"><input type="radio" name="kind" value="owner_claim" x-model="kind" class="check rounded-full"> <span><strong>Mời chính chủ nhận hồ sơ</strong><br><span class="text-ink-soft">{{ $profile->displayName() }} tự quản lý hồ sơ của mình.</span></span></label>
                            @endif
                        </div>
                    </fieldset>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.field label="Mối quan hệ" name="relationship" hint="Ví dụ: Con gái, Cháu, Hàng xóm">
                            <input class="input" id="relationship" name="relationship" maxlength="60">
                        </x-ui.field>
                        <x-ui.field label="Cách gửi" name="channel">
                            <select class="select" id="channel" name="channel" x-model="channel">
                                <option value="link">Đường dẫn / mã QR</option>
                                <option value="phone">Ghi chú số điện thoại người nhận</option>
                                <option value="email">Ghi chú email người nhận</option>
                            </select>
                        </x-ui.field>
                    </div>
                    <div x-show="channel !== 'link'" x-cloak>
                        <x-ui.field label="Số điện thoại hoặc email người nhận" name="target" hint="Chỉ để bạn ghi nhớ. Hệ thống chưa tự gửi SMS/email lời mời.">
                            <input class="input" id="target" name="target" maxlength="190">
                        </x-ui.field>
                    </div>
                    <fieldset x-show="kind === 'share'">
                        <legend class="label mb-1">Người này được phép</legend>
                        <p class="hint mb-3">Chọn từng quyền. Vị trí, hồ sơ bệnh án và xuất dữ liệu là quyền nhạy cảm, không tự bật.</p>
                        <div class="grid gap-2.5 sm:grid-cols-2">
                            @foreach ($scopeConfig as $scope => $meta)
                                @php $allowed = care_access()->canGrantScope(auth()->user(), $profile, $scope); @endphp
                                <label class="choice {{ $allowed ? '' : 'cursor-not-allowed opacity-60' }}">
                                    <input type="checkbox" name="scopes[]" value="{{ $scope }}" class="check" @disabled(! $allowed) @checked(in_array($scope, config('danava.scope_presets.family_light'), true))>
                                    <span><span class="font-semibold">{{ $meta['label'] }}</span>
                                        @if ($meta['sensitive'])<span class="badge badge-warning ml-1 px-2 py-0.5 text-xs">Nhạy cảm</span>@endif
                                        <br><span class="text-sm text-ink-soft">{{ $allowed ? $meta['hint'] : 'Cần chủ hồ sơ/đại diện đã xác nhận mới cấp được.' }}</span></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <p class="card-rose p-4 text-[0.9375rem]" x-show="kind === 'owner_claim'" x-cloak>Khi {{ $profile->displayName() }} chấp nhận, hồ sơ thuộc về tài khoản của họ. Bạn vẫn giữ quyền chăm sóc thường ngày và họ có thể điều chỉnh hoặc thu hồi bất cứ lúc nào.</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal')">Hủy</button>
                        <button class="btn btn-primary">Tạo lời mời</button>
                    </div>
                </form>
            </x-ui.modal>
        @endif
    @endunless
</x-layouts.app>
