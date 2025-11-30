<?php

namespace App\Livewire\Common\Appointment;

use Livewire\Component;
use App\Models\Appointment;
use Livewire\WithPagination;

class AppointmentList extends Component
{
    use WithPagination;

    public array $filters = [];
    public string $role = 'admin'; // admin, doctor, staff

    public function render()
    {
        $query = Appointment::query();

        // Apply role-based filtering
        if ($this->role === 'doctor' && auth()->user()->doctor) {
            $query->where('doctor_id', auth()->user()->doctor->id);
        } elseif ($this->role === 'staff') {
            $query->whereJsonContains('assigned_staff_ids', auth()->id());
        }

        // Apply filters
        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['patient_id'])) {
            $query->where('patient_id', $this->filters['patient_id']);
        }

        $appointments = $query->with(['patient', 'doctor.user', 'service'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.common.appointment.appointment-list', [
            'appointments' => $appointments,
        ]);
    }
}
