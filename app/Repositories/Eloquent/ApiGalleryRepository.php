<?php

namespace App\Repositories\Eloquent;

use App\Models\GalleryCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ApiGalleryRepository extends ApiBaseRepository
{
    public function __construct(GalleryCategory $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all active gallery categories with images
     */
    public function getCategoriesWithImages(): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->with(['images' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get gallery by category
     */
    public function getGalleryByCategory(int $categoryId): ?GalleryCategory
    {
        return $this->model
            ->where('id', $categoryId)
            ->where('is_active', true)
            ->with(['images' => function ($query) {
                $query->where('is_active', true);
            }])
            ->first();
    }

    /**
     * Format gallery category for API response
     */
    public function formatCategory($category): array
    {
        return [
            'id' => $category->id,
            'name' => $this->getLocalizedField($category->name_en, $category->name_ar),
            'description' => $this->getLocalizedField($category->description_en, $category->description_ar),
            'images' => $category->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'title' => $this->getLocalizedField($image->title_en, $image->title_ar),
                    'description' => $this->getLocalizedField($image->description_en, $image->description_ar),
                    'image_path' => $image->image_path ? Storage::url($image->image_path) : null,
                ];
            }),
        ];
    }
}

