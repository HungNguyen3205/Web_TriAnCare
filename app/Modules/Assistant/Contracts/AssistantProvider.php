<?php

namespace App\Modules\Assistant\Contracts;

use App\Modules\Assistant\Support\AssistantReply;

/**
 * Ranh giới tích hợp mô hình AI cho ANNA.
 *
 * Implementation phải: có timeout ngắn (không treo request PHP), không ném exception ra ngoài
 * cho lỗi mạng/provider (trả AssistantReply::error/unavailable), không ghi nội dung hội thoại vào log.
 */
interface AssistantProvider
{
    /** Tên provider để lưu audit: none|http_chat|simulator|... */
    public function name(): string;

    /**
     * @param  array<int, array{role:string, content:string}>  $messages  role: system|user|assistant
     * @param  array{max_tokens?:int, timeout?:int}  $options
     */
    public function complete(array $messages, array $options = []): AssistantReply;
}
