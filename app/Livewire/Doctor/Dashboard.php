<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render(AppointmentRepositoryInterface $appointmentRepo)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return view('livewire.doctor.dashboard', [
                'todayAppointments' => collect(),
                'upcomingAppointments' => collect(),
            ])->layout('layouts.doctor', ['title' => __('common.dashboard')]);
        }

        $todayAppointments = $appointmentRepo->getByDoctor($doctor->id)
            ->where('scheduled_date', today())
            ->whereIn('status', ['approved', 'scheduled'])
            ->take(5);

        $upcomingAppointments = $appointmentRepo->getByDoctor($doctor->id)
            ->where('scheduled_date', '>', today())
            ->whereIn('status', ['approved', 'scheduled'])
            ->take(5);

        return view('livewire.doctor.dashboard', [
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
        ])->layout('layouts.doctor', ['title' => __('common.dashboard')]);
    }
}
