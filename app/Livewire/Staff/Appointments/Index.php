<?php

namespace App\Livewire\Staff\Appointments;

use Livewire\Component;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render(AppointmentRepositoryInterface $appointmentRepo)
    {
        $appointments = $appointmentRepo->getByStaff(Auth::id())
            ->paginate(15);

        return view('livewire.staff.appointments.index', [
            'appointments' => $appointments,
        ])->layout('layouts.staff', ['title' => __('common.appointments')]);
    }
}
