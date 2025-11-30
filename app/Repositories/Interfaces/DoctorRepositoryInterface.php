<?php

namespace App\Repositories\Interfaces;

use App\Models\Doctor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DoctorRepositoryInterface extends RepositoryInterface
{
    public function getActive(): Collection;
    public function getBySpecialization(int $specializationId): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
}
