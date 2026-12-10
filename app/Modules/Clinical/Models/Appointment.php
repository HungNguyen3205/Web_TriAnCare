<?php

namespace App\Modules\Clinical\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Messaging\Models\Conversation;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasPublicUuid;

    protected $table = 'appointments';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'shared_document_ids' => 'array',
            'hold_expires_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function availabilitySlot(): BelongsTo
    {
        return $this->belongsTo(AvailabilitySlot::class, 'availability_slot_id');
    }

    public function bookedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by_user_id');
    }

    public function cancelledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_user_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_profile_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function events(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AppointmentEvent::class, 'appointment_id')->orderBy('id');
    }

    public function notes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ConsultationNote::class, 'appointment_id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['held', 'confirmed'], true);
    }

    public function statusLabel(): string
    {
        return [
            'held' => 'Đang giữ chỗ', 'confirmed' => 'Đã xác nhận', 'completed' => 'Đã hoàn tất', 'cancelled' => 'Đã hủy',
            'no_show' => 'Vắng mặt', 'rescheduled' => 'Đã đổi lịch', 'expired' => 'Hết hạn giữ chỗ',
        ][$this->status] ?? $this->status;
    }

    public function statusTone(): string
    {
        return ['held' => 'warning', 'confirmed' => 'success', 'completed' => 'neutral', 'cancelled' => 'danger', 'no_show' => 'danger', 'rescheduled' => 'neutral', 'expired' => 'neutral'][$this->status] ?? 'neutral';
    }

    public function paymentLabel(): string
    {
        return ['not_required' => 'Không cần thanh toán', 'unpaid' => 'Chưa thanh toán', 'pending' => 'Đang chờ thanh toán', 'paid' => 'Đã thanh toán', 'refunded' => 'Đã hoàn tiền'][$this->payment_status] ?? $this->payment_status;
    }

    public function modeLabel(): string
    {
        return ['video' => 'Tư vấn video', 'clinic' => 'Tại phòng khám', 'home' => 'Tại nhà'][$this->mode] ?? $this->mode;
    }
}
