<?php

namespace App\Livewire\Staff;

use Livewire\Component;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render(AppointmentRepositoryInterface $appointmentRepo)
    {
        $assignedAppointments = $appointmentRepo->getByStaff(Auth::id())
            ->where('scheduled_date', '>=', today())
            ->whereIn('status', ['approved', 'scheduled'])
            ->take(10);

        return view('livewire.staff.dashboard', [
            'assignedAppointments' => $assignedAppointments,
        ])->layout('layouts.staff', ['title' => __('common.dashboard')]);
    }
}
