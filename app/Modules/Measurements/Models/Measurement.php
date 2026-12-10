<?php

namespace App\Modules\Measurements\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Devices\Models\Device;
use App\Modules\Devices\Models\SyncSession;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Measurement extends Model
{
    use HasPublicUuid;

    protected $table = 'measurements';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'value' => 'float',
            'structured_value' => 'array',
            'original_value' => 'float',
            'measured_at' => 'datetime',
            'received_at' => 'datetime',
            'quality_flags' => 'array',
            'provenance' => 'array',
            'is_backfill' => 'boolean',
            'is_demo' => 'boolean',
            'voided_at' => 'datetime',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function enteredByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by_user_id');
    }

    public function sourceDevice(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'source_device_id');
    }

    public function syncSession(): BelongsTo
    {
        return $this->belongsTo(SyncSession::class, 'sync_session_id');
    }

    public function bloodPressure(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(BloodPressureReading::class, 'measurement_id');
    }

    public function sleepSession(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SleepSession::class, 'measurement_id');
    }

    public function ecgSession(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(EcgSession::class, 'measurement_id');
    }

    public function revisions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MeasurementRevision::class, 'measurement_id')->latest('id');
    }

    /** Chỉ các phép đo còn hiệu lực (chưa bị hủy). */
    public function scopeValid($query)
    {
        return $query->whereNull('voided_at');
    }

    /** Giá trị hiển thị: "122/78", "7 giờ 20 phút", "72"… Thiếu thì "—", không bao giờ thành 0. */
    public function displayValue(): string
    {
        return \App\Modules\Measurements\Services\MeasurementQuery::formatValue($this->metric_type, $this->value, $this->structured_value);
    }

    public function unitLabel(): ?string
    {
        return in_array($this->metric_type, ['sleep', 'ecg'], true) ? null : $this->normalized_unit;
    }

    /** Thời điểm đo theo đúng múi giờ lúc đo (timezone_offset). */
    public function measuredLocal(): \Illuminate\Support\Carbon
    {
        return $this->measured_at->copy()->utcOffset((int) $this->timezone_offset);
    }
}
