<?php

namespace App\Modules\Identity\Services;

use App\Mail\OtpCodeMail;
use App\Modules\Identity\Models\OtpCode;
use App\Modules\Platform\Models\ProviderConfiguration;
use App\Support\Demo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * OTP có hết hạn, giới hạn lần thử và chống gửi lại lạm dụng.
 * Mã không bao giờ được ghi vào log hay audit; chỉ lưu hash.
 */
class OtpService
{
    /** Chuẩn hóa định danh: email viết thường hoặc số điện thoại E.164. */
    public static function normalizeIdentifier(string $raw): ?string
    {
        $raw = trim($raw);
        if (str_contains($raw, '@')) {
            return filter_var($raw, FILTER_VALIDATE_EMAIL) ? mb_strtolower($raw) : null;
        }

        return phone_e164($raw);
    }

    public static function isEmail(string $identifier): bool
    {
        return str_contains($identifier, '@');
    }

    /**
     * Tạo và gửi mã. Trả về mã CHỈ khi đang ở môi trường demo (để hiển thị có nhãn DEMO).
     *
     * @throws ValidationException
     */
    public function send(string $identifier, string $purpose, ?string $ip = null): ?string
    {
        $config = config('danava.otp');
        $latest = OtpCode::where('identifier', $identifier)->where('purpose', $purpose)->latest('id')->first();

        if ($latest && $latest->last_sent_at && $latest->last_sent_at->diffInSeconds(now()) < $config['resend_cooldown_seconds']) {
            $wait = $config['resend_cooldown_seconds'] - (int) $latest->last_sent_at->diffInSeconds(now());
            throw ValidationException::withMessages(['code' => "Vui lòng chờ {$wait} giây trước khi yêu cầu mã mới."]);
        }

        $sentLastHour = OtpCode::where('identifier', $identifier)->where('created_at', '>', now()->subHour())->count();
        if ($sentLastHour >= $config['max_sends_per_hour']) {
            throw ValidationException::withMessages(['code' => 'Bạn đã yêu cầu quá nhiều mã. Vui lòng thử lại sau một giờ.']);
        }

        $code = (string) random_int(100000, 999999);

        // Vô hiệu các mã cũ cùng mục đích.
        OtpCode::where('identifier', $identifier)->where('purpose', $purpose)->whereNull('consumed_at')->update(['consumed_at' => now()]);

        OtpCode::create([
            'identifier' => $identifier,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'max_attempts' => $config['max_attempts'],
            'last_sent_at' => now(),
            'expires_at' => now()->addSeconds($config['ttl_seconds']),
            'ip' => $ip,
        ]);

        if (Demo::enabled()) {
            // Demo: không gửi ra ngoài, giao diện hiển thị mã kèm nhãn DEMO.
            return $code;
        }

        if (self::isEmail($identifier)) {
            Mail::to($identifier)->send(new OtpCodeMail($code, (int) ($config['ttl_seconds'] / 60)));

            return null;
        }

        // SMS chỉ gửi khi quản trị đã cấu hình provider hợp lệ; không giả vờ đã gửi.
        $sms = ProviderConfiguration::where('key', 'sms')->first();
        if (! $sms || $sms->status !== 'active') {
            throw ValidationException::withMessages([
                'identifier' => 'Kênh SMS chưa được cấu hình nên chưa thể gửi mã tới số điện thoại. Vui lòng dùng email hoặc liên hệ hỗ trợ.',
            ]);
        }
        app(\App\Modules\Messaging\Contracts\SmsGateway::class)->send($identifier, "Ma xac thuc DANAVA Care: {$code}");

        return null;
    }

    /** @throws ValidationException */
    public function verify(string $identifier, string $purpose, string $code): void
    {
        $otp = OtpCode::where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            throw ValidationException::withMessages(['code' => 'Mã đã hết hạn. Vui lòng yêu cầu mã mới.']);
        }
        if ($otp->attempts >= $otp->max_attempts) {
            throw ValidationException::withMessages(['code' => 'Bạn đã nhập sai quá số lần cho phép. Vui lòng yêu cầu mã mới.']);
        }

        // Tăng số lần thử trước khi so khớp để chống đoán song song.
        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            $left = max(0, $otp->max_attempts - $otp->attempts);
            throw ValidationException::withMessages(['code' => "Mã chưa đúng. Bạn còn {$left} lần thử."]);
        }

        $otp->update(['consumed_at' => now()]);
    }
}
