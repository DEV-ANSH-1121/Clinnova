<?php

namespace App\Livewire\Admin\Appointments;

use Livewire\Component;
use App\Models\Appointment;

class Show extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment)
    {
        $this->appointment = $appointment->load(['patient', 'doctor.user', 'service', 'staff']);
    }

    public function render()
    {
        return view('livewire.admin.appointments.show')
            ->layout('layouts.admin', ['title' => __('Appointment Details')]);
    }
}
