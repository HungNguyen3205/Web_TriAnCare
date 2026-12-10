<?php

namespace App\Modules\Assistant\Services;

use Illuminate\Support\Str;

/**
 * Lưới an toàn về giao tiếp: nhận diện mô tả tình huống khẩn trong tin nhắn để ANNA
 * dừng trò chuyện thường và hướng tới liên hệ trợ giúp. KHÔNG phải chẩn đoán, KHÔNG tự phát
 * cảnh báo: luồng SOS/rule đã duyệt vận hành độc lập với AI.
 */
class EmergencyDetector
{
    public function matches(string $text): bool
    {
        $plain = $this->normalize($text);
        $ascii = Str::ascii($plain);

        foreach ((array) config('assistant.emergency_phrases') as $phrase) {
            $needle = $this->normalize($phrase);
            // So khớp cả bản có dấu và không dấu (người cao tuổi hay gõ không dấu).
            if (str_contains($plain, $needle) || str_contains($ascii, Str::ascii($needle))) {
                return true;
            }
        }

        return false;
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', mb_strtolower($text)));
    }
}
