<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'image',
        'link_type',
        'link_id',
        'external_url',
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
     * Get localized title
     */
    public function getTitleAttribute(): ?string
    {
        return lang_text($this->title_en, $this->title_ar);
    }
}
