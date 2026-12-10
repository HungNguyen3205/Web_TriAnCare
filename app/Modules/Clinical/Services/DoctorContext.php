<?php

namespace App\Modules\Clinical\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Services\CareAccess;
use App\Modules\Clinical\Models\DoctorProfile;
use Illuminate\Support\Facades\DB;

/** Ngữ cảnh bác sĩ: hồ sơ chuyên môn và danh sách người theo dõi TRONG QUYỀN. */
class DoctorContext
{
    public function __construct(private CareAccess $access) {}

    public function profile(User $user): ?DoctorProfile
    {
        return DoctorProfile::where('user_id', $user->id)->first();
    }

    /** Hồ sơ bác sĩ được xem với tư cách bác sĩ (consent + phân công còn hiệu lực). @return array<int,int> */
    public function patientIds(User $user): array
    {
        $ids = [];
        foreach ($this->access->map($user) as $profileId => $entry) {
            if ($entry['via'] === 'doctor') {
                $ids[] = $profileId;
            }
        }

        return $ids;
    }

    /** Dừng 404 nếu hồ sơ không thuộc phạm vi bác sĩ (không lộ sự tồn tại). */
    public function authorizePatient(User $user, CareProfile $profile, ?string $scope = null): void
    {
        abort_unless(in_array((int) $profile->id, $this->patientIds($user), true), 404);
        if ($scope !== null) {
            $this->access->authorize($user, $profile, $scope);
        }
    }

    /** Chỉ số mới nhất theo loại, kèm nguồn và độ mới. Chỉ gọi sau khi đã kiểm scope metrics.view. */
    public function latestMetrics(int $profileId): array
    {
        $types = config('metrics.types');
        $latestIds = DB::table('measurements')
            ->where('care_profile_id', $profileId)->whereNull('voided_at')
            ->groupBy('metric_type')->selectRaw('MAX(measured_at) as measured_at, metric_type')->get();

        $out = [];
        foreach ($latestIds as $row) {
            if (! isset($types[$row->metric_type])) {
                continue;
            }
            $m = DB::table('measurements')->where('care_profile_id', $profileId)->where('metric_type', $row->metric_type)
                ->whereNull('voided_at')->where('measured_at', $row->measured_at)->orderByDesc('id')->first();
            $def = $types[$row->metric_type];
            $display = $m->value === null ? '—' : fmt_number($m->value, $def['decimals'] ?? 1);
            if ($row->metric_type === 'blood_pressure') {
                $bp = DB::table('blood_pressure_readings')->where('measurement_id', $m->id)->first();
                $display = $bp ? "{$bp->systolic}/{$bp->diastolic}" : '—';
            } elseif ($row->metric_type === 'sleep') {
                $sleep = DB::table('sleep_sessions')->where('measurement_id', $m->id)->first();
                $minutes = $sleep->total_minutes ?? ($m->value !== null ? (int) $m->value : null);
                $display = $minutes === null ? '—' : intdiv($minutes, 60).' giờ '.($minutes % 60).' phút';
            }
            $staleHours = $def['stale_after_hours'] ?? null;
            $out[$row->metric_type] = [
                'label' => $def['short'] ?? $def['label'],
                'icon' => $def['icon'],
                'display' => $display,
                'unit' => in_array($row->metric_type, ['sleep', 'ecg'], true) ? null : $def['unit'],
                'measured_at' => $m->measured_at,
                'source_type' => $m->source_type,
                'is_demo' => (bool) $m->is_demo,
                'quality_status' => $m->quality_status,
                'stale' => $staleHours !== null && now()->diffInHours($m->measured_at, true) > $staleHours,
            ];
        }

        return array_replace(array_intersect_key(array_flip(array_keys($types)), $out), $out);
    }
}
