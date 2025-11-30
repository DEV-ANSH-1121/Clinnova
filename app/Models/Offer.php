<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'image',
        'price_before',
        'price_after',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_before' => 'decimal:2',
            'price_after' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get localized title
     */
    public function getTitleAttribute(): string
    {
        return lang_text($this->title_en, $this->title_ar);
    }

    /**
     * Get localized description
     */
    public function getDescriptionAttribute(): ?string
    {
        return lang_text($this->description_en, $this->description_ar);
    }
}
