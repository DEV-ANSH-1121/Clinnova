<?php

namespace App\Livewire\Doctor\Services;

use Livewire\Component;
use App\Models\Service;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public function render()
    {
        $doctor = Auth::user()->doctor;
        $services = Service::where('is_active', true)->get();

        return view('livewire.doctor.services.index', [
            'services' => $services,
            'doctor' => $doctor,
        ])->layout('layouts.doctor', ['title' => __('common.services')]);
    }
}
