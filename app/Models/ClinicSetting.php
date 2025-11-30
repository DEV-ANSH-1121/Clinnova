<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_name_en',
        'clinic_name_ar',
        'logo',
        'address_en',
        'address_ar',
        'phone',
        'email',
        'whatsapp',
        'about_us_en',
        'about_us_ar',
        'terms_en',
        'terms_ar',
        'privacy_policy_en',
        'privacy_policy_ar',
        'appointment_reminder_days',
        'follow_up_days',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    /**
     * Get localized clinic name
     */
    public function getClinicNameAttribute(): string
    {
        return lang_text($this->clinic_name_en, $this->clinic_name_ar);
    }

    /**
     * Get localized address
     */
    public function getAddressAttribute(): ?string
    {
        return lang_text($this->address_en, $this->address_ar);
    }

    /**
     * Get localized about us
     */
    public function getAboutUsAttribute(): ?string
    {
        return lang_text($this->about_us_en, $this->about_us_ar);
    }

    /**
     * Get localized terms
     */
    public function getTermsAttribute(): ?string
    {
        return lang_text($this->terms_en, $this->terms_ar);
    }

    /**
     * Get localized privacy policy
     */
    public function getPrivacyPolicyAttribute(): ?string
    {
        return lang_text($this->privacy_policy_en, $this->privacy_policy_ar);
    }

    /**
     * Get singleton instance
     */
    public static function getInstance(): self
    {
        return static::firstOrCreate([], [
            'clinic_name_en' => config('app.name'),
            'appointment_reminder_days' => 1,
            'follow_up_days' => 30,
        ]);
    }
}
