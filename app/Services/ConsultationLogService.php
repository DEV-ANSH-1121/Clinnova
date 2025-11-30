<?php

namespace App\Services;

use App\Models\ConsultationLog;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class ConsultationLogService
{
    /**
     * Log an action for an appointment
     */
    public function log(
        Appointment $appointment,
        string $action,
        array $payload = [],
        ?string $notes = null
    ): ConsultationLog {
        return ConsultationLog::create([
            'appointment_id' => $appointment->id,
            'user_id' => Auth::id(),
            'action' => $action,
            'payload' => $payload,
            'notes' => $notes,
        ]);
    }

    /**
     * Log appointment request
     */
    public function logRequest(Appointment $appointment): ConsultationLog
    {
        return $this->log($appointment, 'requested', [
            'requested_date' => $appointment->requested_date,
            'requested_slot' => $appointment->requested_slot,
        ]);
    }

    /**
     * Log appointment approval
     */
    public function logApproval(Appointment $appointment, ?string $notes = null): ConsultationLog
    {
        return $this->log($appointment, 'approved', [
            'scheduled_date' => $appointment->scheduled_date,
            'scheduled_time' => $appointment->scheduled_time,
        ], $notes);
    }

    /**
     * Log appointment rejection
     */
    public function logRejection(Appointment $appointment, string $reason): ConsultationLog
    {
        return $this->log($appointment, 'rejected', [
            'reason' => $reason,
        ]);
    }

    /**
     * Log doctor replacement
     */
    public function logDoctorReplacement(
        Appointment $appointment,
        int $oldDoctorId,
        int $newDoctorId,
        ?string $notes = null
    ): ConsultationLog {
        return $this->log($appointment, 'doctor_replaced', [
            'old_doctor_id' => $oldDoctorId,
            'new_doctor_id' => $newDoctorId,
        ], $notes);
    }

    /**
     * Log staff assignment
     */
    public function logStaffAssignment(Appointment $appointment, array $staffIds): ConsultationLog
    {
        return $this->log($appointment, 'staff_assigned', [
            'staff_ids' => $staffIds,
        ]);
    }

    /**
     * Log staff unassignment
     */
    public function logStaffUnassignment(Appointment $appointment, array $staffIds): ConsultationLog
    {
        return $this->log($appointment, 'staff_unassigned', [
            'staff_ids' => $staffIds,
        ]);
    }

    /**
     * Log report upload
     */
    public function logReportUpload(Appointment $appointment, int $reportId): ConsultationLog
    {
        return $this->log($appointment, 'report_uploaded', [
            'report_id' => $reportId,
        ]);
    }

    /**
     * Log consultation completion
     */
    public function logConsultation(Appointment $appointment, ?string $notes = null): ConsultationLog
    {
        return $this->log($appointment, 'consulted', [], $notes);
    }

    /**
     * Log follow-up
     */
    public function logFollowUp(Appointment $appointment, ?string $notes = null): ConsultationLog
    {
        return $this->log($appointment, 'follow_up_added', [], $notes);
    }
}
