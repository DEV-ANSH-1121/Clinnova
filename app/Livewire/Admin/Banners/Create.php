<?php

namespace App\Livewire\Admin\Banners;

use Livewire\Component;
use App\Models\Banner;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $image;

    public array $formData = [
        'title_en' => '',
        'title_ar' => '',
        'link_type' => null,
        'link_id' => null,
        'external_url' => null,
        'is_active' => true,
        'sort_order' => 0,
    ];

    public function save()
    {
        $this->validate([
            'formData.title_en' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
        ]);

        if ($this->image) {
            $uploadService = app(FileUploadService::class);
            $this->formData['image'] = $uploadService->upload($this->image, 'banners');
        }

        Banner::create($this->formData);

        session()->flash('success', 'Banner created successfully');
        return $this->redirect(route('admin.banners.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.banners.create')
            ->layout('layouts.admin', ['title' => __('Create Banner')]);
    }
}
