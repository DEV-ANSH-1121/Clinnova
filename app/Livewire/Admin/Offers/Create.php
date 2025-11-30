<?php

namespace App\Livewire\Admin\Offers;

use Livewire\Component;
use App\Models\Offer;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $image;

    public array $formData = [
        'title_en' => '',
        'title_ar' => '',
        'description_en' => '',
        'description_ar' => '',
        'price_before' => null,
        'price_after' => null,
        'start_date' => '',
        'end_date' => '',
        'is_active' => true,
    ];

    public function save()
    {
        $this->validate([
            'formData.title_en' => 'required|string|max:255',
            'formData.price_before' => 'nullable|numeric|min:0',
            'formData.price_after' => 'nullable|numeric|min:0',
            'formData.start_date' => 'nullable|date',
            'formData.end_date' => 'nullable|date|after_or_equal:formData.start_date',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($this->image) {
            $uploadService = app(FileUploadService::class);
            $this->formData['image'] = $uploadService->upload($this->image, 'offers');
        }

        Offer::create($this->formData);

        session()->flash('success', 'Offer created successfully');
        return $this->redirect(route('admin.offers.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.offers.create')
            ->layout('layouts.admin', ['title' => __('Create Offer')]);
    }
}
