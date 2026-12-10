<x-layouts.base title="Đang mất kết nối">
    <main id="main" class="mx-auto flex min-h-dvh max-w-md flex-col items-center justify-center px-6 text-center">
        <x-brand.logo />
        <x-ui.state type="offline" title="Bạn đang ngoại tuyến" class="mt-6">
            Ứng dụng không hiển thị số đo mới khi mất mạng và các thao tác (kể cả SOS trong ứng dụng) chưa được gửi.
            Khi cần trợ giúp ngay, hãy gọi điện trực tiếp cho người thân hoặc số khẩn cấp tại địa phương.
            <x-slot:actions><button class="btn btn-primary" onclick="location.reload()">Thử lại</button></x-slot:actions>
        </x-ui.state>
    </main>
</x-layouts.base>
