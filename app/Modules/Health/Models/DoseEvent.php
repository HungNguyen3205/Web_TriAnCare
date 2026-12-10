<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoseEvent extends Model
{
    protected $table = 'dose_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'acted_at' => 'datetime',
            'snoozed_until' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'missed_alert_sent_at' => 'datetime',
        ];
    }

    public function actedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by_user_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_id');
    }

    public function medicationSchedule(): BelongsTo
    {
        return $this->belongsTo(MedicationSchedule::class, 'medication_schedule_id');
    }

    /** @return array{0:string,1:string,2:string} [nhãn, class badge, icon] */
    public function statusMeta(): array
    {
        return [
            'scheduled' => ['Chưa ghi nhận', 'badge-neutral', 'clock'],
            'taken' => ['Đã dùng', 'badge-success', 'check'],
            'snoozed' => ['Đã hoãn', 'badge-info', 'alarm-clock'],
            'skipped' => ['Bỏ qua', 'badge-warning', 'skip-forward'],
            'missed' => ['Bỏ lỡ', 'badge-danger', 'circle-alert'],
        ][$this->status] ?? [$this->status, 'badge-neutral', 'circle-help'];
    }
}
