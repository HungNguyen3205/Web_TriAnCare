<?php

namespace App\Modules\Commerce\Contracts;

use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Support\WebhookPayload;
use Illuminate\Http\Request;

/**
 * Ranh giới tích hợp cổng thanh toán. Hiện chỉ có `sandbox` chạy nội bộ.
 * Cổng thật (VNPay/MoMo/…) cần tài khoản merchant của DANAVA: viết adapter implement interface này,
 * cấu hình provider_configurations.key = payment, rồi đăng ký trong PaymentProviderManager.
 */
interface PaymentProvider
{
    public function key(): string;

    /** URL đưa người dùng tới trang thanh toán. Đến được trang KHÔNG có nghĩa là đã thanh toán. */
    public function checkoutUrl(Payment $payment): string;

    /**
     * Xác thực chữ ký + timestamp của webhook và chuẩn hóa nội dung.
     * Trả null nếu chữ ký sai/hết hạn (handler sẽ ghi rejected).
     */
    public function parseWebhook(Request $request): ?WebhookPayload;

    /** Yêu cầu hoàn tiền phía provider. Trả mã tham chiếu hoàn tiền, hoặc null nếu thất bại. */
    public function refund(Payment $payment, int $amountVnd): ?string;
}
