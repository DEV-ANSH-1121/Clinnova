<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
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
     * Get localized description
     */
    public function getDescriptionAttribute(): ?string
    {
        return lang_text($this->description_en, $this->description_ar);
    }

    /**
     * Relationships
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}
