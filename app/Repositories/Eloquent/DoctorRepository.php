<?php

namespace App\Repositories\Eloquent;

use App\Models\Doctor;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DoctorRepository extends BaseRepository implements DoctorRepositoryInterface
{
    public function __construct(Doctor $model)
    {
        parent::__construct($model);
    }

    public function getActive(): Collection
    {
        return $this->model->where('is_active', true)
            ->with(['user', 'specialization'])
            ->get();
    }

    public function getBySpecialization(int $specializationId): Collection
    {
        return $this->model->where('specialization_id', $specializationId)
            ->where('is_active', true)
            ->with(['user', 'specialization'])
            ->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['user', 'specialization'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
