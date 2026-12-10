<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HealthDocument extends Model
{
    use HasPublicUuid, SoftDeletes;

    protected $table = 'health_documents';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'performed_on' => 'date',
            'is_demo' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function uploadedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function shareLinks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ShareLink::class, 'shareable_id')->where('shareable_type', 'health_documents')->latest('id');
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? 'Khác';
    }

    public const TYPES = ['exam' => 'Kết quả khám', 'lab' => 'Xét nghiệm', 'prescription' => 'Đơn thuốc', 'image' => 'Hình ảnh', 'other' => 'Khác'];
}
