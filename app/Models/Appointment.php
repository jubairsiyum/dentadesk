<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'patient_name',
        'phone',
        'email',
        'age',
        'gender',
        'address',
        'doctor_id',
        'department',
        'tooth_number',
        'dental_problem',
        'visit_type',
        'preferred_date',
        'preferred_time',
        'message',
        'clinical_notes',
        'next_follow_up_date',
        'follow_up_notes',
        'follow_up_status',
        'follow_up_called_at',
        'status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'next_follow_up_date' => 'date',
        'follow_up_called_at' => 'datetime',
        'age' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function treatments()
    {
        return $this->hasMany(Treatment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getFollowUpBadgeAttribute(): string
    {
        return match ($this->follow_up_status) {
            'pending' => 'bg-amber-100 text-amber-800',
            'called' => 'bg-blue-100 text-blue-800',
            'rescheduled' => 'bg-purple-100 text-purple-800',
            'completed' => 'bg-emerald-100 text-emerald-800',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    public function getFollowUpUrgencyAttribute(): string
    {
        if (!$this->next_follow_up_date || $this->follow_up_status === 'completed') {
            return 'none';
        }
        if ($this->next_follow_up_date->isPast() && !$this->next_follow_up_date->isToday()) {
            return 'overdue';
        }
        if ($this->next_follow_up_date->isToday()) {
            return 'today';
        }
        if ($this->next_follow_up_date->diffInDays(today()) <= 3) {
            return 'soon';
        }
        return 'upcoming';
    }
}
