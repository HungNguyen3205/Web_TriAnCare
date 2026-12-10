<?php

namespace App\Modules\Alerts\Models;

use App\Models\User;
use App\Modules\Care\Models\EmergencyContact;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentRecipient extends Model
{
    protected $table = 'incident_recipients';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'notified_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function emergencyContact(): BelongsTo
    {
        return $this->belongsTo(EmergencyContact::class, 'emergency_contact_id');
    }

    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class, 'incident_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
