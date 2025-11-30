<?php

namespace App\Repositories\Eloquent;

use App\Models\Doctor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ApiDoctorRepository extends ApiBaseRepository
{
    public function __construct(Doctor $model)
    {
        parent::__construct($model);
    }

    /**
     * Get doctors for home
     */
    public function getHomeDoctors(): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->where('show_on_home', true)
            ->with(['user', 'specialization'])
            ->get();
    }

    /**
     * Get doctors with search and pagination
     */
    public function getDoctorsWithPagination(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->where('is_active', true)
            ->with(['user', 'specialization']);

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%");
            })->orWhereHas('specialization', function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%");
            })->orWhere('bio_en', 'like', "%{$search}%")
                ->orWhere('bio_ar', 'like', "%{$search}%");
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get doctor by ID
     */
    public function getDoctorById(int $id)
    {
        return $this->model
            ->where('id', $id)
            ->where('is_active', true)
            ->with(['user', 'specialization', 'services'])
            ->first();
    }

    /**
     * Format doctor for API response
     */
    public function formatDoctor($doctor): array
    {
        return [
            'id' => $doctor->id,
            'name' => $this->getLocalizedField($doctor->user->name_en ?? '', $doctor->user->name_ar ?? ''),
            'specialization' => $doctor->specialization 
                ? $this->getLocalizedField($doctor->specialization->name_en, $doctor->specialization->name_ar)
                : null,
            'description' => $this->getLocalizedField($doctor->bio_en, $doctor->bio_ar),
            'logo' => $doctor->profile_image ? Storage::url($doctor->profile_image) : null,
            'experience_years' => $doctor->experience_years,
        ];
    }

    /**
     * Format doctor details for API response (with additional fields)
     */
    public function formatDoctorDetails($doctor): array
    {
        return [
            'id' => $doctor->id,
            'name' => $this->getLocalizedField($doctor->user->name_en ?? '', $doctor->user->name_ar ?? ''),
            'email' => $doctor->user->email ?? null,
            'phone' => $doctor->user->phone ?? null,
            'specialization' => $doctor->specialization 
                ? [
                    'id' => $doctor->specialization->id,
                    'name' => $this->getLocalizedField($doctor->specialization->name_en, $doctor->specialization->name_ar),
                    'description' => $this->getLocalizedField($doctor->specialization->description_en, $doctor->specialization->description_ar),
                ]
                : null,
            'description' => $this->getLocalizedField($doctor->bio_en, $doctor->bio_ar),
            'logo' => $doctor->profile_image ? Storage::url($doctor->profile_image) : null,
            'experience_years' => $doctor->experience_years,
            'default_fee' => $doctor->default_fee ? (float) $doctor->default_fee : null,
            'consultation_fee' => $doctor->consultation_fee,
            'is_active' => $doctor->is_active,
            'show_on_home' => $doctor->show_on_home,
            'services' => $doctor->services->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $this->getLocalizedField($service->name_en, $service->name_ar),
                    'fee' => $service->pivot->fee ? (float) $service->pivot->fee : null,
                ];
            }),
            'created_at' => $doctor->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $doctor->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}

