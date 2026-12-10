<?php

namespace App\Modules\Assistant\Providers;

use App\Modules\Assistant\Contracts\AssistantProvider;
use App\Modules\Assistant\Support\AssistantReply;

/**
 * Chưa cấu hình provider AI: luôn báo "không dùng được". Không bao giờ tạo câu trả lời giả.
 */
class NullProvider implements AssistantProvider
{
    public function __construct(private string $reason = 'not_configured') {}

    public function name(): string
    {
        return 'none';
    }

    public function complete(array $messages, array $options = []): AssistantReply
    {
        return AssistantReply::unavailable($this->reason);
    }
}
