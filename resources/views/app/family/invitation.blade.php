<x-layouts.auth title="Lời mời" :heading="$invitation ? 'Bạn được mời cùng chăm sóc' : 'Lời mời không còn hiệu lực'">
    @if (! $invitation)
        <x-ui.state type="stale" title="Lời mời đã hết hạn hoặc đã được dùng" compact>
            Hãy nhờ người mời tạo lời mời mới.
            <x-slot:actions><a class="btn btn-primary" href="{{ route('app.dashboard') }}">Về ứng dụng</a></x-slot:actions>
        </x-ui.state>
    @else
        <div class="card card-pad">
            <p><strong>{{ $inviter?->name }}</strong> mời bạn
                @if ($ownerClaim) nhận và tự quản lý hồ sơ <strong>{{ $profile->full_name }}</strong> của chính bạn.
                @else tham gia chăm sóc <strong>{{ $profile->displayName() }}</strong>@if ($invitation->relationship) với vai trò <strong>{{ $invitation->relationship }}</strong>@endif. @endif
            </p>
            @unless ($ownerClaim)
                <p class="label mt-4">Bạn sẽ được phép:</p>
                <ul class="mt-2 space-y-2">
                    @foreach ($invitation->scopes ?? [] as $scope)
                        <li class="flex items-start gap-2.5"><x-icon name="circle-check" class="mt-0.5 size-5 text-success" /> {{ config('danava.scopes')[$scope]['label'] ?? $scope }}</li>
                    @endforeach
                </ul>
            @endunless
            <p class="mt-4 text-sm text-ink-soft">Lời mời hết hạn lúc {{ fmt_time($invitation->expires_at) }}. Bạn có thể ngừng theo dõi bất cứ lúc nào.</p>
            @error('invitation') <p class="error-text mt-3">{{ $message }}</p> @enderror
        </div>
        <form method="POST" action="{{ route('invitations.respond', $token) }}" class="mt-5 flex gap-3">
            @csrf
            <button name="decision" value="decline" class="btn btn-secondary flex-1">Từ chối</button>
            <button name="decision" value="accept" class="btn btn-primary flex-1">Chấp nhận</button>
        </form>
    @endif
</x-layouts.auth>
