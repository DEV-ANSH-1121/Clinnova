<?php

namespace App\Livewire\Admin\Services;

use Livewire\Component;
use App\Models\Service;

class Edit extends Component
{
    public Service $service;

    public array $formData = [];

    public function mount(Service $service)
    {
        $this->service = $service;

        $this->formData = [
            'name_en' => $service->name_en,
            'name_ar' => $service->name_ar,
            'description_en' => $service->description_en,
            'description_ar' => $service->description_ar,
            'price' => $service->price,
            'is_active' => $service->is_active,
            'sort_order' => $service->sort_order,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.price' => 'nullable|numeric|min:0',
        ]);

        $this->service->update($this->formData);

        session()->flash('success', 'Service updated successfully');
        return $this->redirect(route('admin.services.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.services.edit')
            ->layout('layouts.admin', ['title' => __('Edit Service')]);
    }
}
