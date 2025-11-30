<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ApiServiceRepository extends ApiBaseRepository
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }

    /**
     * Get services for home
     */
    public function getHomeServices(): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->where('show_on_home', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get services with search and pagination
     */
    public function getServicesWithPagination(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('sort_order')->paginate($perPage);
    }

    /**
     * Get service by ID
     */
    public function getServiceById(int $id)
    {
        return $this->model
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Format service for API response
     */
    public function formatService($service): array
    {
        return [
            'id' => $service->id,
            'name' => $this->getLocalizedField($service->name_en, $service->name_ar),
            'description' => $this->getLocalizedField($service->description_en, $service->description_ar),
            'logo' => $service->logo ? Storage::url($service->logo) : null,
            'price' => $service->price ? (float) $service->price : null,
        ];
    }

    /**
     * Format service details for API response (with additional fields)
     */
    public function formatServiceDetails($service): array
    {
        return [
            'id' => $service->id,
            'name' => $this->getLocalizedField($service->name_en, $service->name_ar),
            'description' => $this->getLocalizedField($service->description_en, $service->description_ar),
            'logo' => $service->logo ? Storage::url($service->logo) : null,
            'price' => $service->price ? (float) $service->price : null,
            'is_active' => $service->is_active,
            'show_on_home' => $service->show_on_home,
            'sort_order' => $service->sort_order,
            'created_at' => $service->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $service->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}

