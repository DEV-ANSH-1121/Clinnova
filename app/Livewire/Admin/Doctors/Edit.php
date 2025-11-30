<?php

namespace App\Livewire\Admin\Doctors;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Doctor $doctor;
    public $user;
    public $specializations;
    public $profileImage;

    public array $formData = [];

    public function mount(Doctor $doctor)
    {
        $this->doctor = $doctor;
        $this->user = $doctor->user;
        $this->specializations = Specialization::where('is_active', true)->get();

        $this->formData = [
            'name_en' => $this->user->name_en,
            'name_ar' => $this->user->name_ar,
            'email' => $this->user->email,
            'phone' => $this->user->phone,
            'gender' => $this->user->gender,
            'dob' => $this->user->dob?->format('Y-m-d'),
            'civil_id' => $this->user->civil_id,
            'specialization_id' => $this->doctor->specialization_id,
            'experience_years' => $this->doctor->experience_years,
            'default_fee' => $this->doctor->default_fee,
            'bio_en' => $this->doctor->bio_en,
            'bio_ar' => $this->doctor->bio_ar,
            'is_active' => $this->doctor->is_active,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.email' => 'required|email|unique:users,email,' . $this->user->id,
            'formData.phone' => 'nullable|string',
            'formData.gender' => 'nullable|in:male,female',
            'formData.specialization_id' => 'nullable|exists:specializations,id',
            'formData.experience_years' => 'nullable|integer|min:0',
            'formData.default_fee' => 'nullable|numeric|min:0',
            'profileImage' => 'nullable|image|max:2048',
        ]);

        if ($this->profileImage) {
            $uploadService = app(FileUploadService::class);
            $this->formData['profile_image'] = $uploadService->upload($this->profileImage, 'profiles');
        }

        $this->user->update([
            'name_en' => $this->formData['name_en'],
            'name_ar' => !empty($this->formData['name_ar']) ? $this->formData['name_ar'] : null,
            'email' => $this->formData['email'],
            'phone' => !empty($this->formData['phone']) ? $this->formData['phone'] : null,
            'gender' => !empty($this->formData['gender']) ? $this->formData['gender'] : null,
            'dob' => !empty($this->formData['dob']) ? date('Y-m-d', strtotime($this->formData['dob'])) : null,
            'civil_id' => !empty($this->formData['civil_id']) ? $this->formData['civil_id'] : null,
            'profile_image' => $this->formData['profile_image'] ?? $this->user->profile_image,
        ]);

        $this->doctor->update([
            'specialization_id' => $this->formData['specialization_id'] ?? null,
            'experience_years' => $this->formData['experience_years'] ?? 0,
            'default_fee' => $this->formData['default_fee'] ?? null,
            'bio_en' => $this->formData['bio_en'] ?? null,
            'bio_ar' => $this->formData['bio_ar'] ?? null,
            'is_active' => $this->formData['is_active'] ?? true,
        ]);

        session()->flash('success', 'Doctor updated successfully');
        return $this->redirect(route('admin.doctors.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.doctors.edit')
            ->layout('layouts.admin', ['title' => __('Edit Doctor')]);
    }
}
