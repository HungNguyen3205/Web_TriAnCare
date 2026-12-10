<?php

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Services\CareAccess;
use App\Support\Audit;
use App\Support\Brand;
use App\Support\Demo;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

if (! function_exists('brand')) {
    /** Giá trị thương hiệu (CMS ghi đè config). Ví dụ: brand('product_name'). */
    function brand(string $key, ?string $default = null): ?string
    {
        return Brand::get($key, $default);
    }
}

if (! function_exists('care_access')) {
    function care_access(): CareAccess
    {
        return app(CareAccess::class);
    }
}

if (! function_exists('current_profile')) {
    /** Hồ sơ đang hoạt động của request (đã được middleware kiểm quyền). */
    function current_profile(): ?CareProfile
    {
        return request()->attributes->get('care_profile');
    }
}

if (! function_exists('can_profile')) {
    /** Người dùng hiện tại có scope với hồ sơ đang hoạt động (hoặc hồ sơ chỉ định)? */
    function can_profile(string $scope, CareProfile|int|null $profile = null): bool
    {
        $user = auth()->user();
        $profile ??= current_profile();

        return $user instanceof User && $profile !== null && care_access()->can($user, $profile, $scope);
    }
}

if (! function_exists('audit')) {
    /** Ghi audit log. KHÔNG đưa nội dung bệnh án, token hay OTP vào $meta. */
    function audit(string $action, ?Model $subject = null, array $meta = [], ?int $careProfileId = null): void
    {
        Audit::log($action, $subject, $meta, $careProfileId);
    }
}

if (! function_exists('demo_enabled')) {
    function demo_enabled(): bool
    {
        return Demo::enabled();
    }
}

if (! function_exists('display_tz')) {
    function display_tz(): string
    {
        return auth()->user()?->timezone ?: config('danava.display_timezone');
    }
}

if (! function_exists('local_time')) {
    /** Chuyển thời điểm UTC sang múi giờ hiển thị của người dùng. */
    function local_time(CarbonInterface|string|null $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        return Carbon::parse($value)->setTimezone(display_tz());
    }
}

if (! function_exists('fmt_time')) {
    /** Định dạng theo múi giờ hiển thị. Mặc định "09:39 · 10/12/2026". */
    function fmt_time(CarbonInterface|string|null $value, string $format = 'H:i · d/m/Y', string $empty = '—'): string
    {
        return $value === null ? $empty : local_time($value)->format($format);
    }
}

if (! function_exists('fmt_relative')) {
    /** "2 phút trước" bằng tiếng Việt. */
    function fmt_relative(CarbonInterface|string|null $value, string $empty = 'Chưa có'): string
    {
        return $value === null ? $empty : Carbon::parse($value)->locale(app()->getLocale())->diffForHumans();
    }
}

if (! function_exists('fmt_day')) {
    /** "Hôm nay", "Hôm qua" hoặc "Thứ Năm, 10/12". */
    function fmt_day(CarbonInterface|string|null $value): string
    {
        if ($value === null) {
            return '—';
        }
        $local = local_time($value);
        $today = now(display_tz())->startOfDay();
        $diff = (int) $today->diffInDays($local->copy()->startOfDay(), false);

        return match ($diff) {
            0 => 'Hôm nay',
            -1 => 'Hôm qua',
            1 => 'Ngày mai',
            default => ucfirst($local->locale('vi')->isoFormat('dddd, DD/MM')),
        };
    }
}

if (! function_exists('vnd')) {
    /** 199000 -> "199.000 ₫" */
    function vnd(int|string|null $amount): string
    {
        return $amount === null ? '—' : number_format((int) $amount, 0, ',', '.').' ₫';
    }
}

if (! function_exists('fmt_number')) {
    /** Số theo kiểu Việt Nam, bỏ số 0 thừa: 36.50 -> "36,5". Null -> "—" (không bao giờ thành 0). */
    function fmt_number(int|float|string|null $value, int $maxDecimals = 1): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        $formatted = number_format((float) $value, $maxDecimals, ',', '.');

        return $maxDecimals > 0 ? rtrim(rtrim($formatted, '0'), ',') : $formatted;
    }
}

if (! function_exists('phone_e164')) {
    /** Chuẩn hóa số điện thoại về E.164 (mặc định +84). Trả null nếu không hợp lệ. */
    function phone_e164(?string $raw, string $defaultCountry = '84'): ?string
    {
        if ($raw === null) {
            return null;
        }
        $digits = preg_replace('/[^\d+]/', '', trim($raw));
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '+')) {
            $normalized = '+'.preg_replace('/\D/', '', $digits);
        } elseif (str_starts_with($digits, '00')) {
            $normalized = '+'.substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $normalized = '+'.$defaultCountry.substr($digits, 1);
        } elseif (str_starts_with($digits, $defaultCountry) && strlen($digits) >= 10) {
            $normalized = '+'.$digits;
        } else {
            $normalized = '+'.$defaultCountry.$digits;
        }

        return preg_match('/^\+[1-9]\d{7,14}$/', $normalized) ? $normalized : null;
    }
}

if (! function_exists('phone_display')) {
    /** +84935917677 -> "0935 917 677" */
    function phone_display(?string $e164): string
    {
        if (! $e164) {
            return '—';
        }
        if (str_starts_with($e164, '+84')) {
            $local = '0'.substr($e164, 3);

            return trim(preg_replace('/^(\d{4})(\d{3})(\d+)$/', '$1 $2 $3', $local));
        }

        return $e164;
    }
}

if (! function_exists('mask_contact')) {
    /** Che bớt email/số điện thoại khi hiển thị cho người không phải chủ. */
    function mask_contact(?string $value): string
    {
        if (! $value) {
            return '—';
        }
        if (str_contains($value, '@')) {
            [$name, $domain] = explode('@', $value, 2);

            return mb_substr($name, 0, 2).'•••@'.$domain;
        }

        return mb_substr($value, 0, 4).'•••'.mb_substr($value, -3);
    }
}
