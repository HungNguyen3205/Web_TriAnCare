<?php

namespace App\Modules\Messaging\Channels;

/**
 * Kết quả THẬT của một lần gửi qua kênh.
 * status: sent (provider/DB đã nhận) | delivered (provider xác nhận tới nơi) | failed | not_configured | simulated
 */
class ChannelResult
{
    public function __construct(
        public string $status,
        public ?string $provider = null,
        public ?string $providerMessageId = null,
        public ?string $error = null,
        public bool $simulated = false,
    ) {}

    public static function sent(string $provider, ?string $messageId = null): self
    {
        return new self('sent', $provider, $messageId);
    }

    public static function failed(string $provider, string $error): self
    {
        return new self('failed', $provider, null, mb_substr($error, 0, 480));
    }

    public static function notConfigured(string $reason = 'Kênh chưa được cấu hình'): self
    {
        return new self('not_configured', null, null, $reason);
    }

    public static function simulated(bool $ok = true, ?string $error = null): self
    {
        return new self($ok ? 'simulated' : 'failed', 'simulator', null, $error, true);
    }

    /** Người nhận có thể đã nhận được qua kênh này (không đồng nghĩa đã đọc hay đã hỗ trợ). */
    public function reached(): bool
    {
        return in_array($this->status, ['sent', 'delivered', 'simulated'], true);
    }
}
