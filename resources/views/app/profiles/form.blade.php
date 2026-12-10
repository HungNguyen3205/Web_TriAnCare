@php $editing = $mode === 'edit'; @endphp
<x-layouts.app :title="$editing ? 'Sửa hồ sơ' : 'Thêm hồ sơ chăm sóc'" :back="route('app.dashboard')">
    <div class="mx-auto max-w-3xl">
        <x-ui.page-header :title="$editing ? 'Hồ sơ '.$profile->displayName() : 'Thêm hồ sơ chăm sóc'"
                          :lead="$editing ? 'Thông tin cần thiết cho việc chăm sóc. Mọi thay đổi đều được ghi lại lịch sử.' : 'Tạo hồ sơ cho chính bạn hoặc cho người thân bạn đang chăm sóc.'" />

        @if ($editing && $profile->needsRepresentationConfirmation() && ($via ?? null) === \App\Modules\Care\Services\CareAccess::REPRESENTATIVE_PENDING)
            <div class="card-rose mb-6 p-5">
                <p class="flex items-center gap-2 font-semibold"><x-icon name="shield-alert" class="text-brand" /> Hồ sơ đang chờ xác nhận đại diện</p>
                <p class="mt-1 text-ink-soft">Bạn tạo hồ sơ này thay cho người thân. Cho tới khi được xác nhận, bạn chưa thể xuất dữ liệu, chia sẻ vị trí hay cấp quyền xem hồ sơ bệnh án cho người khác. Cách tốt nhất là mời chính người thân tạo tài khoản và nhận hồ sơ (mục Gia đình).</p>
                <form method="POST" action="{{ route('app.profiles.attest', $profile) }}" class="mt-4 space-y-3">
                    @csrf
                    <label class="choice"><input type="radio" name="basis" value="consented" class="check rounded-full" required> <span><strong>Người thân đã đồng ý</strong> để tôi quản lý hồ sơ này thay họ.</span></label>
                    <label class="choice"><input type="radio" name="basis" value="legal_guardian" class="check rounded-full"> <span><strong>Tôi là người giám hộ / đại diện hợp pháp</strong> của người được chăm sóc.</span></label>
                    <label class="flex items-start gap-3"><input type="checkbox" name="confirm" value="1" class="check mt-1" required> <span>Tôi chịu trách nhiệm về nội dung khai nhận này. Việc khai nhận được lưu lại và người thân có thể thu hồi bất cứ lúc nào.</span></label>
                    <button class="btn btn-dark">Ghi nhận tư cách đại diện</button>
                </form>
            </div>
        @endif

        <form method="POST" action="{{ $editing ? route('app.profiles.update', $profile) : route('app.profiles.store') }}" class="card card-pad space-y-5">
            @csrf
            @if ($editing) @method('PUT') @endif

            @unless ($editing)
                <fieldset>
                    <legend class="label mb-2">Hồ sơ này dành cho</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="choice items-center"><input type="radio" name="for_self" value="0" class="check rounded-full" @checked(! old('for_self'))> <span class="font-semibold">Người thân của tôi</span></label>
                        <label class="choice items-center"><input type="radio" name="for_self" value="1" class="check rounded-full" @checked(old('for_self'))> <span class="font-semibold">Chính tôi</span></label>
                    </div>
                    @error('for_self') <p class="error-text mt-1">{{ $message }}</p> @enderror
                </fieldset>
            @endunless

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field label="Họ và tên" name="full_name" required>
                    <input class="input" id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required>
                </x-ui.field>
                <x-ui.field label="Cách xưng hô mong muốn" name="preferred_name" hint="Ví dụ: Mẹ, Bà Hoa">
                    <input class="input" id="preferred_name" name="preferred_name" value="{{ old('preferred_name', $profile->preferred_name) }}">
                </x-ui.field>
                <x-ui.field label="Ngày sinh" name="date_of_birth">
                    <input class="input" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $profile->date_of_birth?->toDateString()) }}">
                </x-ui.field>
                <x-ui.field label="Giới tính" name="gender">
                    <select class="select" id="gender" name="gender">
                        <option value="">Không nêu</option>
                        @foreach (['female' => 'Nữ', 'male' => 'Nam', 'other' => 'Khác'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('gender', $profile->gender) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Số điện thoại" name="phone">
                    <input class="input" id="phone" name="phone" inputmode="tel" value="{{ old('phone', $profile->phone ? phone_display($profile->phone) : '') }}">
                </x-ui.field>
                <x-ui.field label="Màu ảnh đại diện" name="avatar_tone">
                    <select class="select" id="avatar_tone" name="avatar_tone">
                        @foreach (['rose' => 'Hồng đỏ', 'plum' => 'Hồng tím', 'amber' => 'Hổ phách', 'charcoal' => 'Than'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('avatar_tone', $profile->avatar_tone ?? 'rose') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
            </div>
            <x-ui.field label="Địa chỉ" name="address" hint="Giúp người hỗ trợ biết nơi cần đến khi có sự việc.">
                <input class="input" id="address" name="address" value="{{ old('address', $profile->address) }}">
            </x-ui.field>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field label="Chiều cao (cm)" name="height_cm">
                    <input class="input" id="height_cm" name="height_cm" inputmode="decimal" value="{{ old('height_cm', $profile->height_cm) }}">
                </x-ui.field>
                <x-ui.field label="Cân nặng (kg)" name="weight_kg">
                    <input class="input" id="weight_kg" name="weight_kg" inputmode="decimal" value="{{ old('weight_kg', $profile->weight_kg) }}">
                </x-ui.field>
            </div>
            <x-ui.field label="Mục tiêu chăm sóc" name="care_goals">
                <textarea class="textarea" id="care_goals" name="care_goals">{{ old('care_goals', $profile->care_goals) }}</textarea>
            </x-ui.field>
            <x-ui.field label="Ghi chú" name="notes" hint="Ghi chú của gia đình, không phải ghi chú chuyên môn của bác sĩ.">
                <textarea class="textarea" id="notes" name="notes">{{ old('notes', $profile->notes) }}</textarea>
            </x-ui.field>
            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('app.dashboard') }}" class="btn btn-secondary">Hủy</a>
                <button class="btn btn-primary">{{ $editing ? 'Lưu thay đổi' : 'Tạo hồ sơ' }}</button>
            </div>
        </form>

        @if ($editing && ($revisions ?? collect())->isNotEmpty())
            <section class="mt-8">
                <h2 class="section-title mb-3">Lịch sử thay đổi</h2>
                <ul class="card divide-y divide-line/70">
                    @foreach ($revisions as $revision)
                        <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 text-[0.9375rem]">
                            <span><strong>{{ $revision->actorUser?->name ?? 'Hệ thống' }}</strong> đã cập nhật {{ count($revision->changes['fields'] ?? []) }} trường</span>
                            <span class="text-ink-soft">{{ fmt_time($revision->created_at) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts.app>
