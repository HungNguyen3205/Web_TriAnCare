@php $isTerms = $doc === 'terms'; @endphp
<x-layouts.base :title="$isTerms ? 'Điều khoản sử dụng' : 'Chính sách quyền riêng tư'" :index="true">
    <main id="main" class="mx-auto max-w-3xl px-5 py-10">
        <a href="{{ route('home') }}" class="no-underline"><x-brand.logo /></a>
        <h1 class="page-title mt-8">{{ $isTerms ? 'Điều khoản sử dụng' : 'Chính sách quyền riêng tư' }}</h1>
        <p class="badge badge-warning mt-3"><x-icon name="triangle-alert" class="size-4" /> Bản nháp — cần rà soát pháp lý trước khi phát hành</p>
        <div class="prose-care mt-6">
            @if ($isTerms)
                <p>{{ brand('product_name') }} hỗ trợ gia đình theo dõi và phối hợp chăm sóc. Ứng dụng không phải thiết bị y tế, không chẩn đoán, không kê đơn và không phải dịch vụ cấp cứu.</p>
                <p>Chỉ số từ thiết bị đeo mang tính tham khảo. Khi có tình huống nguy cấp, hãy gọi trực tiếp số khẩn cấp tại địa phương.</p>
                <p>Giá gói hiển thị trong bản demo là dữ liệu mẫu, chưa phải bảng giá chính thức.</p>
            @else
                <p>Dữ liệu sức khỏe thuộc về người được chăm sóc. Việc chia sẻ được thực hiện theo từng quyền riêng, có thời hạn và thu hồi được.</p>
                <p>Vị trí, hồ sơ bệnh án và xuất dữ liệu là quyền nhạy cảm, không tự bật khi tham gia nhóm gia đình.</p>
                <p>Dữ liệu sức khỏe, hội thoại và giọng nói không dùng cho quảng cáo. Bạn có thể yêu cầu xuất hoặc xóa dữ liệu trong mục Cá nhân.</p>
            @endif
            <p>Liên hệ: {{ brand('support_email') }} · {{ brand('support_phone') }}</p>
        </div>
    </main>
</x-layouts.base>
