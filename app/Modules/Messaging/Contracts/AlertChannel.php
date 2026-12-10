<?php

namespace App\Modules\Messaging\Contracts;

use App\Models\User;
use App\Modules\Messaging\Channels\ChannelMessage;
use App\Modules\Messaging\Channels\ChannelResult;

/**
 * Ranh giới tích hợp cho một kênh gửi cảnh báo/nhắc việc.
 * Kênh chưa có credentials phải trả ChannelResult::notConfigured() — không bao giờ giả "đã gửi".
 */
interface AlertChannel
{
    public function key(): string;

    public function send(User $recipient, ChannelMessage $message): ChannelResult;
}
