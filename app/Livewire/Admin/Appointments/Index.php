<?php

namespace App\Livewire\Admin\Appointments;

use Livewire\Component;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render(AppointmentRepositoryInterface $appointmentRepo)
    {
        $filters = [];

        if ($this->statusFilter) {
            $filters['status'] = $this->statusFilter;
        }

        $appointments = $appointmentRepo->paginate(15, $filters);

        return view('livewire.admin.appointments.index', [
            'appointments' => $appointments,
        ])->layout('layouts.admin', ['title' => __('common.appointments')]);
    }
}
