<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens, HasRoles;

    protected $fillable = [
        'name_en',
        'name_ar',
        'email',
        'phone',
        'gender',
        'dob',
        'civil_id',
        'profile_image',
        'password',
        'password_reset_otp',
        'password_reset_otp_expires_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dob' => 'date',
            'password_reset_otp_expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get localized name
     */
    public function getNameAttribute(): string
    {
        return lang_text($this->name_en, $this->name_ar);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $name = $this->name;
        return Str::of($name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Relationships
     */
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function appointmentsAsStaff()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_staff', 'staff_id', 'appointment_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'uploaded_by');
    }

    public function consultationLogs()
    {
        return $this->hasMany(ConsultationLog::class);
    }
}
