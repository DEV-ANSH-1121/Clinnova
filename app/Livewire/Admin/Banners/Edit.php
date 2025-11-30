<?php

namespace App\Livewire\Admin\Banners;

use Livewire\Component;
use App\Models\Banner;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Banner $banner;
    public $image;

    public array $formData = [];

    public function mount(Banner $banner)
    {
        $this->banner = $banner;

        $this->formData = [
            'title_en' => $banner->title_en,
            'title_ar' => $banner->title_ar,
            'link_type' => $banner->link_type,
            'link_id' => $banner->link_id,
            'external_url' => $banner->external_url,
            'is_active' => $banner->is_active,
            'sort_order' => $banner->sort_order,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.title_en' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($this->image) {
            $uploadService = app(FileUploadService::class);
            $this->formData['image'] = $uploadService->upload($this->image, 'banners');
        } else {
            $this->formData['image'] = $this->banner->image;
        }

        $this->banner->update($this->formData);

        session()->flash('success', 'Banner updated successfully');
        return $this->redirect(route('admin.banners.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.banners.edit')
            ->layout('layouts.admin', ['title' => __('Edit Banner')]);
    }
}
