<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'is_enabled',
        'enabled_for_roles',
    ];

    protected function casts(): array
    {
        return [
            'enabled_for_roles' => 'array',
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * Get localized name
     */
    public function getDisplayNameAttribute(): string
    {
        return lang_text($this->name_en, $this->name_ar) ?: $this->name;
    }

    /**
     * Get localized description
     */
    public function getDescriptionAttribute(): ?string
    {
        return lang_text($this->description_en, $this->description_ar);
    }
}
