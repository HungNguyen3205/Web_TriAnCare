<?php

namespace App\Modules\Commerce\Support;

/** Nội dung webhook đã qua kiểm chữ ký, chuẩn hóa giữa các provider. */
final class WebhookPayload
{
    public function __construct(
        public string $eventId,
        public string $eventType,      // payment.succeeded | payment.failed | payment.cancelled
        public string $paymentUuid,
        public int $amountVnd,
        public string $currency,
        public ?string $providerRef,
        public int $timestamp,
        /** @var array<string, mixed> bản đã lược bỏ trường nhạy cảm, để lưu có thời hạn */
        public array $redacted = [],
    ) {}
}
