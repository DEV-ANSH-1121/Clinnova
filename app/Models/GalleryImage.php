<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'image_path',
        'description_en',
        'description_ar',
        'meta',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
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
    public function categories()
    {
        return $this->belongsToMany(GalleryCategory::class, 'gallery_category_image', 'gallery_image_id', 'gallery_category_id')
            ->withPivot('sort_order')
            ->orderBy('gallery_category_image.sort_order')
            ->withTimestamps();
    }
}
