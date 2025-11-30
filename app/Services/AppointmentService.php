<?php

namespace App\Services;

use App\Models\Appointment;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use App\Services\ConsultationLogService;
use Illuminate\Support\Facades\DB;

class AppointmentService
{
    public function __construct(
        protected AppointmentRepositoryInterface $repository,
        protected ConsultationLogService $logService
    ) {}

    /**
     * Create appointment request
     */
    public function createRequest(array $data): Appointment
    {
        $appointment = $this->repository->create($data);
        $this->logService->logRequest($appointment);
        return $appointment;
    }

    /**
     * Approve appointment
     */
    public function approve(int $id, array $data): ?Appointment
    {
        $appointment = $this->repository->find($id);
        if (!$appointment) {
            return null;
        }

        $appointment->update([
            'status' => 'approved',
            'scheduled_date' => $data['scheduled_date'] ?? null,
            'scheduled_time' => $data['scheduled_time'] ?? null,
        ]);

        $this->logService->logApproval($appointment, $data['notes'] ?? null);
        return $appointment;
    }

    /**
     * Reject appointment
     */
    public function reject(int $id, string $reason): ?Appointment
    {
        $appointment = $this->repository->find($id);
        if (!$appointment) {
            return null;
        }

        $appointment->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        $this->logService->logRejection($appointment, $reason);
        return $appointment;
    }

    /**
     * Replace doctor
     */
    public function replaceDoctor(int $id, int $newDoctorId, ?string $notes = null): ?Appointment
    {
        $appointment = $this->repository->find($id);
        if (!$appointment) {
            return null;
        }

        $oldDoctorId = $appointment->doctor_id;
        $appointment->update(['doctor_id' => $newDoctorId]);

        $this->logService->logDoctorReplacement($appointment, $oldDoctorId, $newDoctorId, $notes);
        return $appointment;
    }

    /**
     * Assign staff
     */
    public function assignStaff(int $id, array $staffIds): ?Appointment
    {
        $appointment = $this->repository->find($id);
        if (!$appointment) {
            return null;
        }

        DB::table('appointment_staff')->where('appointment_id', $id)->delete();

        foreach ($staffIds as $staffId) {
            DB::table('appointment_staff')->insert([
                'appointment_id' => $id,
                'staff_id' => $staffId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $appointment->update(['assigned_staff_ids' => $staffIds]);
        $this->logService->logStaffAssignment($appointment, $staffIds);
        return $appointment;
    }

    /**
     * Complete consultation
     */
    public function completeConsultation(int $id, ?string $treatmentSummary = null): ?Appointment
    {
        $appointment = $this->repository->find($id);
        if (!$appointment) {
            return null;
        }

        $appointment->update([
            'status' => 'consulted',
            'treatment_summary' => $treatmentSummary,
        ]);

        $this->logService->logConsultation($appointment, $treatmentSummary);
        return $appointment;
    }
}
