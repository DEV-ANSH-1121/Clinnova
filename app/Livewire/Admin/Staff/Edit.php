<?php

namespace App\Livewire\Admin\Staff;

use Livewire\Component;
use App\Models\User;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public User $user;
    public $profileImage;

    public array $formData = [];

    public function mount(User $user)
    {
        $this->user = $user;

        $this->formData = [
            'name_en' => $this->user->name_en,
            'name_ar' => $this->user->name_ar,
            'email' => $this->user->email,
            'phone' => $this->user->phone,
            'gender' => $this->user->gender,
            'dob' => $this->user->dob?->format('Y-m-d'),
            'is_active' => $this->user->is_active,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.email' => 'required|email|unique:users,email,' . $this->user->id,
            'formData.phone' => 'nullable|string',
            'formData.gender' => 'nullable|in:male,female',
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
            'profile_image' => $this->formData['profile_image'] ?? $this->user->profile_image,
            'is_active' => $this->formData['is_active'] ?? true,
        ]);

        session()->flash('success', 'Staff updated successfully');
        return $this->redirect(route('admin.staff.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.staff.edit')
            ->layout('layouts.admin', ['title' => __('Edit Staff')]);
    }
}
