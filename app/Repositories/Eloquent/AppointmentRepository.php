<?php

namespace App\Repositories\Eloquent;

use App\Models\Appointment;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AppointmentRepository extends BaseRepository implements AppointmentRepositoryInterface
{
    public function __construct(Appointment $model)
    {
        parent::__construct($model);
    }

    public function getByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->get();
    }

    public function getByPatient(int $patientId): Collection
    {
        return $this->model->where('patient_id', $patientId)->get();
    }

    public function getByDoctor(int $doctorId): Collection
    {
        return $this->model->where('doctor_id', $doctorId)->get();
    }

    public function getByStaff(int $staffId): Collection
    {
        return $this->model->whereJsonContains('assigned_staff_ids', $staffId)->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['doctor_id'])) {
            $query->where('doctor_id', $filters['doctor_id']);
        }

        if (isset($filters['patient_id'])) {
            $query->where('patient_id', $filters['patient_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('scheduled_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('scheduled_date', '<=', $filters['date_to']);
        }

        return $query->with(['patient', 'doctor', 'service'])->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getUpcoming(int $limit = 10): Collection
    {
        return $this->model->where('scheduled_date', '>=', now())
            ->whereIn('status', ['approved', 'scheduled'])
            ->orderBy('scheduled_date')
            ->limit($limit)
            ->get();
    }
}
