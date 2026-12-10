<?php

namespace App\Modules\Alerts\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Devices\Models\Device;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    use HasPublicUuid;

    protected $table = 'incidents';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'location' => 'array',
            'client_pressed_at' => 'datetime',
            'server_received_at' => 'datetime',
            'next_escalation_at' => 'datetime',
            'expires_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'assisting_since' => 'datetime',
            'resolved_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function acknowledgedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by_user_id');
    }

    public function assistingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assisting_user_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function escalationPolicy(): BelongsTo
    {
        return $this->belongsTo(EscalationPolicy::class, 'escalation_policy_id');
    }

    public function resolvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id');
    }

    public function ruleVersion(): BelongsTo
    {
        return $this->belongsTo(AlertRuleVersion::class, 'rule_version_id');
    }

    public function sourceDevice(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'source_device_id');
    }

    public function triggeredByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by_user_id');
    }

    public const OPEN_STATUSES = ['created', 'dispatching', 'awaiting_ack', 'partially_delivered', 'escalated', 'failed', 'acknowledged', 'assisting'];

    public const TERMINAL_STATUSES = ['resolved', 'cancelled', 'expired'];

    public function events(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(IncidentEvent::class)->orderBy('id');
    }

    public function recipients(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(IncidentRecipient::class);
    }

    public function deliveryAttempts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DeliveryAttempt::class);
    }

    public function acknowledgements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(IncidentAcknowledgement::class);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN_STATUSES, true);
    }

    public function typeLabel(): string
    {
        return [
            'sos_manual' => 'SOS chủ động',
            'sos_device' => 'SOS từ thiết bị',
            'rule' => 'Dữ liệu cần xem xét',
            'technical_offline' => 'Thiết bị mất kết nối',
            'technical_battery' => 'Thiết bị sắp hết pin',
            'missed_dose' => 'Bỏ lỡ liều thuốc',
        ][$this->type] ?? $this->type;
    }

    /** @return array{0:string,1:string,2:string} [nhãn, class badge, icon] */
    public function statusMeta(): array
    {
        return [
            'created' => ['Mới tạo', 'badge-danger', 'circle-alert'],
            'dispatching' => ['Đang gửi thông báo', 'badge-danger', 'send'],
            'awaiting_ack' => ['Chờ người nhận xác nhận', 'badge-danger', 'bell-ring'],
            'partially_delivered' => ['Gửi được một phần', 'badge-warning', 'triangle-alert'],
            'escalated' => ['Đã leo thang, chờ xác nhận', 'badge-danger', 'trending-up'],
            'failed' => ['Chưa gửi được tới ai', 'badge-danger', 'circle-x'],
            'acknowledged' => ['Đã có người xác nhận', 'badge-info', 'eye'],
            'assisting' => ['Đang có người hỗ trợ', 'badge-info', 'hand-helping'],
            'resolved' => ['Đã đóng', 'badge-success', 'circle-check'],
            'cancelled' => ['Đã hủy', 'badge-neutral', 'ban'],
            'expired' => ['Hết hạn, không ai xác nhận', 'badge-neutral', 'clock-alert'],
        ][$this->status] ?? [$this->status, 'badge-neutral', 'circle-help'];
    }
}
