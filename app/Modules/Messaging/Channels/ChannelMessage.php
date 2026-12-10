<?php

namespace App\Modules\Messaging\Channels;

/**
 * Nội dung gửi qua kênh. $lockScreen là nội dung TỐI THIỂU cho màn hình khóa/SMS/push
 * (không chứa bệnh án); chi tiết chỉ xem được sau khi xác thực trong ứng dụng.
 */
class ChannelMessage
{
    public function __construct(
        public string $category,
        public string $title,
        public string $body,
        public string $lockScreen,
        public ?string $url = null,
        public array $options = [],
    ) {}
}
