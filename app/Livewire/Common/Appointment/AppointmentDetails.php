<?php

namespace App\Livewire\Common\Appointment;

use Livewire\Component;
use App\Models\Appointment;
use App\Services\ConsultationLogService;

class AppointmentDetails extends Component
{
    public Appointment $appointment;
    public string $role = 'admin';

    public function mount(Appointment $appointment, string $role = 'admin')
    {
        $this->appointment = $appointment;
        $this->role = $role;
    }

    public function render(ConsultationLogService $logService)
    {
        $logs = $this->appointment->logs()->with('user')->orderBy('created_at', 'desc')->get();

        return view('livewire.common.appointment.appointment-details', [
            'logs' => $logs,
        ]);
    }
}
