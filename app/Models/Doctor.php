<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization_id',
        'experience_years',
        'consultation_fee',
        'default_fee',
        'bio_en',
        'bio_ar',
        'profile_image',
        'is_active',
        'show_on_home',
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'array',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
        ];
    }

    /**
     * Get localized bio
     */
    public function getBioAttribute(): ?string
    {
        return lang_text($this->bio_en, $this->bio_ar);
    }

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specialization()
    {
        return $this->belongsTo(Specialization::class);
    }

    public function availability()
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'doctor_services')
            ->withPivot('fee')
            ->withTimestamps();
    }

    /**
     * Get availability for a specific year
     */
    public function getAvailabilityForYear(int $year): ?DoctorAvailability
    {
        return $this->availability()->where('year', $year)->first();
    }
}
