<?php

namespace App\Livewire\Admin\Doctors;

use Livewire\Component;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function render(DoctorRepositoryInterface $doctorRepo)
    {
        $doctors = $doctorRepo->paginate(15);

        return view('livewire.admin.doctors.index', [
            'doctors' => $doctors,
        ])->layout('layouts.admin', ['title' => __('common.doctors')]);
    }
}
