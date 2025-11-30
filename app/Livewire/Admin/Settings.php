<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ClinicSetting;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public ClinicSetting $settings;
    public $logo;

    public array $formData = [];

    public function mount()
    {
        $this->settings = ClinicSetting::getInstance();

        $this->formData = [
            'clinic_name_en' => $this->settings->clinic_name_en,
            'clinic_name_ar' => $this->settings->clinic_name_ar,
            'phone' => $this->settings->phone,
            'email' => $this->settings->email,
            'whatsapp' => $this->settings->whatsapp,
            'appointment_reminder_days' => $this->settings->appointment_reminder_days ?? 1,
            'follow_up_days' => $this->settings->follow_up_days ?? 30,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.clinic_name_en' => 'required|string|max:255',
            'formData.phone' => 'nullable|string',
            'formData.email' => 'nullable|email',
            'formData.whatsapp' => 'nullable|string',
            'formData.appointment_reminder_days' => 'nullable|integer|min:0',
            'formData.follow_up_days' => 'nullable|integer|min:0',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($this->logo) {
            $uploadService = app(FileUploadService::class);
            $this->formData['logo'] = $uploadService->upload($this->logo, 'settings');
        } else {
            $this->formData['logo'] = $this->settings->logo;
        }

        $this->settings->update($this->formData);

        session()->flash('success', 'Settings saved successfully');
        $this->mount(); // Reload settings
    }

    public function render()
    {
        return view('livewire.admin.settings')
            ->layout('layouts.admin', ['title' => __('common.settings')]);
    }
}
