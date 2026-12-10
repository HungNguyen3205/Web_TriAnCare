<?php

namespace App\Modules\Messaging\Notifications;

use Illuminate\Notifications\Notification;

class InAppNotification extends Notification
{
    public function __construct(
        public string $category,
        public string $title,
        public string $body,
        public ?string $url = null,
        public array $options = [],
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'category' => $this->category,
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
            'icon' => $this->options['icon'] ?? 'bell',
            'tone' => $this->options['tone'] ?? 'info',
            'care_profile_id' => $this->options['care_profile_id'] ?? null,
            'dedupe_key' => $this->options['dedupe_key'] ?? null,
        ];
    }
}
