<?php

namespace App\Modules\Clinical\Services;

use App\Modules\Clinical\Models\AvailabilitySlot;
use App\Modules\Clinical\Models\DoctorProfile;
use App\Modules\Clinical\Models\DoctorTimeOff;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /**
     * Tạo slot theo mẫu tuần. Giờ nhập theo múi giờ $timezone, lưu UTC.
     * Bỏ qua slot trùng (unique doctor+start), slot đã qua và slot rơi vào kỳ nghỉ.
     *
     * @param array<int,int> $weekdays ISO 1..7
     * @return int số slot mới
     */
    public function generate(DoctorProfile $doctor, string $fromDate, string $toDate, array $weekdays, string $startTime, string $endTime, int $durationMinutes, int $bufferMinutes, string $timezone): int
    {
        $day = CarbonImmutable::parse($fromDate, $timezone)->startOfDay();
        $last = CarbonImmutable::parse($toDate, $timezone)->startOfDay();
        $timeOff = DoctorTimeOff::where('doctor_profile_id', $doctor->id)->where('ends_at', '>', now())->get();
        $rows = [];
        $now = now();

        for ($guard = 0; $day->lte($last) && $guard < 62; $day = $day->addDay(), $guard++) {
            if (! in_array($day->dayOfWeekIso, $weekdays, true)) {
                continue;
            }
            $cursor = CarbonImmutable::parse($day->toDateString().' '.$startTime, $timezone);
            $close = CarbonImmutable::parse($day->toDateString().' '.$endTime, $timezone);
            while ($cursor->addMinutes($durationMinutes)->lte($close)) {
                $startUtc = $cursor->utc();
                $endUtc = $cursor->addMinutes($durationMinutes)->utc();
                $inTimeOff = $timeOff->contains(fn ($off) => $off->starts_at->lt($endUtc) && $off->ends_at->gt($startUtc));
                if ($startUtc->gt($now) && ! $inTimeOff) {
                    $rows[] = ['doctor_profile_id' => $doctor->id, 'starts_at' => $startUtc, 'ends_at' => $endUtc, 'status' => 'open', 'created_at' => $now, 'updated_at' => $now];
                }
                $cursor = $cursor->addMinutes($durationMinutes + $bufferMinutes);
            }
        }

        $created = 0;
        foreach (array_chunk($rows, 200) as $chunk) {
            $created += DB::table('availability_slots')->insertOrIgnore($chunk);
        }

        return $created;
    }

    /** Ghi nhận kỳ nghỉ và đóng các slot còn trống trong khoảng đó. @return int số slot đang có lịch (không tự hủy) */
    public function addTimeOff(DoctorProfile $doctor, CarbonImmutable $startUtc, CarbonImmutable $endUtc, ?string $reason): int
    {
        return DB::transaction(function () use ($doctor, $startUtc, $endUtc, $reason) {
            DoctorTimeOff::create(['doctor_profile_id' => $doctor->id, 'starts_at' => $startUtc, 'ends_at' => $endUtc, 'reason' => $reason]);
            $overlap = AvailabilitySlot::where('doctor_profile_id', $doctor->id)->where('starts_at', '<', $endUtc)->where('ends_at', '>', $startUtc);
            (clone $overlap)->where('status', 'open')->update(['status' => 'blocked']);

            return (clone $overlap)->whereIn('status', ['held', 'booked'])->count();
        });
    }

    /** Slot còn đặt được, nhóm theo ngày ở múi giờ hiển thị. @return Collection<string, Collection<int, AvailabilitySlot>> */
    public function openSlotsByDay(DoctorProfile $doctor, int $days = 14, int $minMinutes = 0): Collection
    {
        return AvailabilitySlot::where('doctor_profile_id', $doctor->id)
            ->where(fn ($q) => $q->where('status', 'open')->orWhere(fn ($h) => $h->where('status', 'held')->where('hold_expires_at', '<', now())))
            ->where('starts_at', '>', now()->addMinutes(BookingService::MIN_LEAD_MINUTES))
            ->where('starts_at', '<', now()->addDays($days))
            ->orderBy('starts_at')
            ->get()
            ->filter(fn ($slot) => $slot->starts_at->diffInMinutes($slot->ends_at) >= $minMinutes)
            ->groupBy(fn ($slot) => local_time($slot->starts_at)->toDateString());
    }
}
