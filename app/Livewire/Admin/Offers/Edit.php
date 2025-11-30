<?php

namespace App\Livewire\Admin\Offers;

use Livewire\Component;
use App\Models\Offer;
use App\Services\FileUploadService;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Offer $offer;
    public $image;

    public array $formData = [];

    public function mount(Offer $offer)
    {
        $this->offer = $offer;

        $this->formData = [
            'title_en' => $offer->title_en,
            'title_ar' => $offer->title_ar,
            'description_en' => $offer->description_en,
            'description_ar' => $offer->description_ar,
            'price_before' => $offer->price_before,
            'price_after' => $offer->price_after,
            'start_date' => $offer->start_date?->format('Y-m-d'),
            'end_date' => $offer->end_date?->format('Y-m-d'),
            'is_active' => $offer->is_active,
        ];
    }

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
        } else {
            $this->formData['image'] = $this->offer->image;
        }

        $this->offer->update($this->formData);

        session()->flash('success', 'Offer updated successfully');
        return $this->redirect(route('admin.offers.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.offers.edit')
            ->layout('layouts.admin', ['title' => __('Edit Offer')]);
    }
}
