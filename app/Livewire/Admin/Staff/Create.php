<?php

namespace App\Livewire\Admin\Staff;

use Livewire\Component;
use App\Models\User;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    use WithFileUploads;

    public $profileImage;

    public array $formData = [
        'name_en' => '',
        'name_ar' => '',
        'email' => '',
        'phone' => '',
        'password' => '',
        'gender' => '',
        'dob' => '',
        'is_active' => true,
    ];

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.email' => 'required|email|unique:users,email',
            'formData.password' => 'required|string|min:8',
            'formData.phone' => 'nullable|string',
            'formData.gender' => 'nullable|in:male,female',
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
            'is_active' => $this->formData['is_active'] ?? true,
        ];

        if ($this->profileImage) {
            $uploadService = app(FileUploadService::class);
            $userData['profile_image'] = $uploadService->upload($this->profileImage, 'profiles');
        }

        $user = User::create($userData);
        $user->assignRole('staff');

        session()->flash('success', 'Staff created successfully');
        return $this->redirect(route('admin.staff.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.staff.create')
            ->layout('layouts.admin', ['title' => __('Create Staff')]);
    }
}
