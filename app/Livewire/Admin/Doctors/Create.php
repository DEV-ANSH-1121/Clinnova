<?php

namespace App\Livewire\Admin\Doctors;

use Livewire\Component;
use App\Models\Specialization;
use App\Models\User;
use App\Models\Doctor;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    use WithFileUploads;

    public $specializations;
    public $profileImage;

    public array $formData = [
        'name_en' => '',
        'name_ar' => '',
        'email' => '',
        'phone' => '',
        'password' => '',
        'gender' => '',
        'dob' => '',
        'civil_id' => '',
        'specialization_id' => '',
        'experience_years' => 0,
        'default_fee' => null,
        'bio_en' => '',
        'bio_ar' => '',
        'is_active' => true,
    ];

    public function mount()
    {
        $this->specializations = Specialization::where('is_active', true)->get();
    }

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.email' => 'required|email|unique:users,email',
            'formData.password' => 'required|string|min:8',
            'formData.phone' => 'nullable|string',
            'formData.gender' => 'nullable|in:male,female',
            'formData.specialization_id' => 'nullable|exists:specializations,id',
            'formData.experience_years' => 'nullable|integer|min:0',
            'formData.default_fee' => 'nullable|numeric|min:0',
            'profileImage' => 'nullable|image|max:2048',
        ]);

        $userData = [
            'name_en' => $this->formData['name_en'],
            'name_ar' => !empty($this->formData['name_ar']) ? $this->formData['name_ar'] : null,
            'email' => $this->formData['email'],
            'password' => Hash::make($this->formData['password']),
            'phone' => !empty($this->formData['phone']) ? $this->formData['phone'] : null,
            'gender' => !empty($this->formData['gender']) ? $this->formData['gender'] : null,
            'dob' => !empty($this->formData['dob']) ? date('Y-m-d', strtotime($this->formData['dob'])) : null,
            'civil_id' => !empty($this->formData['civil_id']) ? $this->formData['civil_id'] : null,
            'is_active' => $this->formData['is_active'] ?? true,
        ];

        if ($this->profileImage) {
            $uploadService = app(FileUploadService::class);
            $userData['profile_image'] = $uploadService->upload($this->profileImage, 'profiles');
        }

        $user = User::create($userData);
        $user->assignRole('doctor');

        Doctor::create([
            'user_id' => $user->id,
            'specialization_id' => $this->formData['specialization_id'] ?? null,
            'experience_years' => $this->formData['experience_years'] ?? 0,
            'default_fee' => $this->formData['default_fee'] ?? null,
            'bio_en' => $this->formData['bio_en'] ?? null,
            'bio_ar' => $this->formData['bio_ar'] ?? null,
            'is_active' => $this->formData['is_active'] ?? true,
        ]);

        session()->flash('success', 'Doctor created successfully');
        return $this->redirect(route('admin.doctors.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.doctors.create')
            ->layout('layouts.admin', ['title' => __('Create Doctor')]);
    }
}
