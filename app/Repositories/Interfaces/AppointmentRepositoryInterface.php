<?php

namespace App\Repositories\Interfaces;

use App\Models\Appointment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface AppointmentRepositoryInterface extends RepositoryInterface
{
    public function getByStatus(string $status): Collection;
    public function getByPatient(int $patientId): Collection;
    public function getByDoctor(int $doctorId): Collection;
    public function getByStaff(int $staffId): Collection;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getUpcoming(int $limit = 10): Collection;
}
