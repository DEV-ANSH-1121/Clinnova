<?php

namespace App\Livewire\Staff\Appointments;

use Livewire\Component;
use App\Models\Appointment;

class Show extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment)
    {
        // Ensure the appointment is assigned to the current staff
        $assignedStaffIds = $appointment->staff->pluck('id')->toArray();
        $currentUserId = auth()->id();
        if (!$currentUserId || !in_array($currentUserId, $assignedStaffIds)) {
            abort(403);
        }

        $this->appointment = $appointment->load(['patient', 'doctor.user', 'service']);
    }

    public function render()
    {
        return view('livewire.staff.appointments.show')
            ->layout('layouts.staff', ['title' => __('Appointment Details')]);
    }
}
