<?php

namespace App\Modules\Clinical\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationNote extends Model
{
    protected $table = 'consultation_notes';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'follow_up_on' => 'date',
            'ai_draft_used' => 'boolean',
            'signed_at' => 'datetime',
            'shared_with_patient' => 'boolean',
        ];
    }

    public function amends(): BelongsTo
    {
        return $this->belongsTo(ConsultationNote::class, 'amends_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function doctorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_user_id');
    }
}
