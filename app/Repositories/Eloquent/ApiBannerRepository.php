<?php

namespace App\Repositories\Eloquent;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ApiBannerRepository extends ApiBaseRepository
{
    public function __construct(Banner $model)
    {
        parent::__construct($model);
    }

    /**
     * Get active banners for home
     */
    public function getActiveBanners(): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Format banner for API response
     */
    public function formatBanner($banner): array
    {
        return [
            'id' => $banner->id,
            'title' => $this->getLocalizedField($banner->title_en, $banner->title_ar),
            'image' => $banner->image ? Storage::url($banner->image) : null,
            'link_type' => $banner->link_type,
            'link_id' => $banner->link_id,
            'external_url' => $banner->external_url,
        ];
    }
}

