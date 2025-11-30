<?php

namespace App\Livewire\Doctor\Appointments;

use Livewire\Component;
use App\Models\Appointment;

class Show extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment)
    {
        // Ensure the appointment belongs to the current doctor
        $doctor = auth()->user()->doctor;
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $this->appointment = $appointment->load(['patient', 'service', 'staff']);
    }

    public function render()
    {
        return view('livewire.doctor.appointments.show')
            ->layout('layouts.doctor', ['title' => __('Appointment Details')]);
    }
}
