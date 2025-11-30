<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;

class Dashboard extends Component
{
    public function render(UserRepositoryInterface $userRepo, AppointmentRepositoryInterface $appointmentRepo)
    {
        $totalCustomers = $userRepo->getByRole('customer')->count();
        $totalDoctors = $userRepo->getByRole('doctor')->count();
        $totalStaff = $userRepo->getByRole('staff')->count();
        $pendingAppointments = $appointmentRepo->getByStatus('requested')->count();
        $upcomingAppointments = $appointmentRepo->getUpcoming(5);

        return view('livewire.admin.dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalDoctors' => $totalDoctors,
            'totalStaff' => $totalStaff,
            'pendingAppointments' => $pendingAppointments,
            'upcomingAppointments' => $upcomingAppointments,
        ])->layout('layouts.admin', ['title' => __('common.dashboard')]);
    }
}
