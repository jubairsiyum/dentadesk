<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'doctor_id',
        'prescription_date',
        'tooth_number',
        'diagnosis',
        'notes',
        'follow_up_date',
        'follow_up_notes',
        'follow_up_status',
        'follow_up_called_at',
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'follow_up_date' => 'date',
        'follow_up_called_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function getFollowUpAttribute(): ?string
    {
        if (!$this->follow_up_date && !$this->follow_up_notes) {
            return null;
        }
        $parts = [];
        if ($this->follow_up_date) {
            $parts[] = 'Next Visit: ' . $this->follow_up_date->format('d M Y (l)');
        }
        if ($this->follow_up_notes) {
            $parts[] = $this->follow_up_notes;
        }
        return implode(' — ', $parts);
    }
}
