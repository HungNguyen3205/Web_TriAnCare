<?php

namespace App\Modules\Messaging\Contracts;

/**
 * Ranh giới tích hợp SMS. Chưa có provider thật: không bind implementation gửi thật.
 */
interface SmsGateway
{
    /** @return string|null mã tin nhắn của provider nếu có */
    public function send(string $phoneE164, string $text): ?string;
}
