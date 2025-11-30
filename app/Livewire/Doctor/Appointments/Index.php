<?php

namespace App\Livewire\Doctor\Appointments;

use Livewire\Component;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function render(AppointmentRepositoryInterface $appointmentRepo)
    {
        $doctor = Auth::user()->doctor;
        
        if (!$doctor) {
            return view('livewire.doctor.appointments.index', [
                'appointments' => collect(),
            ])->layout('layouts.doctor', ['title' => __('common.appointments')]);
        }

        $filters = ['doctor_id' => $doctor->id];
        if ($this->statusFilter) {
            $filters['status'] = $this->statusFilter;
        }

        $appointments = $appointmentRepo->paginate(15, $filters);

        return view('livewire.doctor.appointments.index', [
            'appointments' => $appointments,
        ])->layout('layouts.doctor', ['title' => __('common.appointments')]);
    }
}
