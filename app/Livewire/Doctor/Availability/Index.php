<?php

namespace App\Livewire\Doctor\Availability;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Services\DoctorAvailabilityService;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public array $workingDays = [];
    public int $year;
    public array $exceptions = [];

    public function mount()
    {
        $this->year = now()->year;
        $doctor = Auth::user()->doctor;
        
        if ($doctor) {
            $availability = $doctor->getAvailabilityForYear($this->year);
            if ($availability) {
                $this->workingDays = $availability->availability_data['working_days'] ?? [];
                $this->exceptions = $availability->availability_data['exceptions'] ?? [];
            } else {
                $this->initializeDefaultWorkingDays();
            }
        } else {
            $this->initializeDefaultWorkingDays();
        }
    }

    protected function initializeDefaultWorkingDays()
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($days as $day) {
            $this->workingDays[$day] = [
                'enabled' => true,
                'start' => '09:00',
                'end' => '17:00',
                'breaks' => [
                    ['start' => '13:00', 'end' => '14:00']
                ]
            ];
        }
    }

    public function save()
    {
        $doctor = Auth::user()->doctor;
        
        if (!$doctor) {
            session()->flash('error', 'Doctor profile not found');
            return;
        }

        $service = app(DoctorAvailabilityService::class);
        $service->generateYearlyAvailability($doctor, $this->year, $this->workingDays, $this->exceptions);

        session()->flash('success', 'Availability saved successfully');
    }

    public function render()
    {
        return view('livewire.doctor.availability.index')
            ->layout('layouts.doctor', ['title' => __('common.availability')]);
    }
}
