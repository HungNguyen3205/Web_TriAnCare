<x-layouts.app title="Liên hệ khẩn cấp" :back="route('app.family.index')">
    <x-ui.page-header title="Liên hệ khẩn cấp" :lead="'Những người '.$profile->displayName().' có thể gọi trực tiếp, và thứ tự nhận cảnh báo trong ứng dụng.'" />

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card" aria-labelledby="contacts-title">
            <h2 id="contacts-title" class="section-title px-5 pt-5 sm:px-6">Số gọi trực tiếp</h2>
            <p class="px-5 text-ink-soft sm:px-6">Dùng được cả khi mất mạng, vì là cuộc gọi điện thoại thông thường.</p>
            <ul class="mt-3 divide-y divide-line/70">
                @forelse ($contacts as $i => $contact)
                    <li class="flex flex-wrap items-center gap-3 px-5 py-4 sm:px-6">
                        <span class="time-chip">{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold">{{ $contact->name }}</p>
                            <p class="text-ink-soft">{{ $contact->relationship ?: 'Liên hệ' }} · <span class="num">{{ phone_display($contact->phone) }}</span></p>
                            @if ($contact->availability_note)<p class="text-sm text-ink-soft">{{ $contact->availability_note }}</p>@endif
                        </div>
                        <a href="tel:{{ $contact->phone }}" class="btn btn-soft btn-sm"><x-icon name="phone" class="size-4" /> Gọi</a>
                        @if ($canEdit)
                            <form method="POST" action="{{ route('app.family.contacts.update', $contact) }}" class="flex gap-1">
                                @csrf @method('PUT')
                                <button name="move" value="up" class="btn btn-ghost btn-icon" aria-label="Đưa {{ $contact->name }} lên" @disabled($loop->first)><x-icon name="arrow-up" /></button>
                                <button name="move" value="down" class="btn btn-ghost btn-icon" aria-label="Đưa {{ $contact->name }} xuống" @disabled($loop->last)><x-icon name="arrow-down" /></button>
                            </form>
                            <form method="POST" action="{{ route('app.family.contacts.destroy', $contact) }}" x-data="confirmSubmit('Xóa liên hệ này?')" @submit="check">
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost btn-icon text-danger" aria-label="Xóa {{ $contact->name }}"><x-icon name="trash-2" /></button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li><x-ui.state compact title="Chưa có liên hệ khẩn cấp">Thêm ít nhất một người để nút SOS luôn có số gọi trực tiếp.</x-ui.state></li>
                @endforelse
            </ul>
            @if ($canEdit)
                <form method="POST" action="{{ route('app.family.contacts.store') }}" class="grid gap-4 border-t border-line p-5 sm:grid-cols-2 sm:p-6">
                    @csrf
                    <x-ui.field label="Tên" name="name" required><input class="input" id="name" name="name" value="{{ old('name') }}" required></x-ui.field>
                    <x-ui.field label="Số điện thoại" name="phone" required><input class="input" id="phone" name="phone" inputmode="tel" value="{{ old('phone') }}" required></x-ui.field>
                    <x-ui.field label="Mối quan hệ" name="relationship"><input class="input" id="relationship" name="relationship" value="{{ old('relationship') }}"></x-ui.field>
                    <x-ui.field label="Ghi chú giờ liên lạc" name="availability_note"><input class="input" id="availability_note" name="availability_note" value="{{ old('availability_note') }}" placeholder="Ví dụ: ngoài giờ hành chính"></x-ui.field>
                    <div class="sm:col-span-2"><button class="btn btn-primary"><x-icon name="plus" /> Thêm liên hệ</button></div>
                </form>
            @endif
        </section>

        <section class="card" aria-labelledby="recipients-title">
            <h2 id="recipients-title" class="section-title px-5 pt-5 sm:px-6">Thứ tự nhận cảnh báo trong ứng dụng</h2>
            <p class="px-5 text-ink-soft sm:px-6">Chỉ những người được cấp quyền “Nhận cảnh báo và SOS”. Chỉnh thứ tự trong chi tiết quyền của từng người ở mục Gia đình.</p>
            <ol class="mt-3 divide-y divide-line/70">
                @forelse ($recipients as $i => $recipient)
                    <li class="flex items-center gap-3 px-5 py-4 sm:px-6">
                        <span class="time-chip">{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1"><p class="font-semibold">{{ $recipient->name }}</p><p class="text-ink-soft">{{ $recipient->relationship ?: 'Được chia sẻ' }}</p></div>
                        <span class="badge {{ $recipient->is_primary_recipient ? 'badge-brand' : 'badge-neutral' }}">{{ $recipient->is_primary_recipient ? 'Chính' : 'Dự phòng' }}</span>
                    </li>
                @empty
                    <li><x-ui.state compact title="Chưa có người nhận cảnh báo">Mời người thân và cấp quyền nhận cảnh báo trong mục Gia đình.</x-ui.state></li>
                @endforelse
            </ol>
            <p class="flex items-start gap-2 border-t border-line p-5 text-sm text-ink-soft"><x-icon name="info" class="mt-0.5 size-4" /> Thông báo trong ứng dụng phụ thuộc mạng và thiết bị của người nhận, không phải dịch vụ cấp cứu. Khi nguy cấp hãy gọi trực tiếp số khẩn cấp tại địa phương.</p>
        </section>
    </div>
</x-layouts.app>
