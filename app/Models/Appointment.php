<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'service_id',
        'type',
        'requested_date',
        'requested_slot',
        'scheduled_date',
        'scheduled_time',
        'status',
        'reason',
        'rejection_reason',
        'treatment_summary',
        'meta',
        'assigned_staff_ids',
    ];

    protected function casts(): array
    {
        return [
            'requested_date' => 'date',
            'scheduled_date' => 'date',
            'scheduled_time' => 'datetime',
            'meta' => 'array',
            'assigned_staff_ids' => 'array',
        ];
    }

    /**
     * Relationships
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function staff()
    {
        return $this->belongsToMany(User::class, 'appointment_staff', 'appointment_id', 'staff_id');
    }

    public function logs()
    {
        return $this->hasMany(ConsultationLog::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
