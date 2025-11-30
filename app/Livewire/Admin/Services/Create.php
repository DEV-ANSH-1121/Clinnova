<?php

namespace App\Livewire\Admin\Services;

use Livewire\Component;
use App\Models\Service;

class Create extends Component
{
    public array $formData = [
        'name_en' => '',
        'name_ar' => '',
        'description_en' => '',
        'description_ar' => '',
        'price' => null,
        'is_active' => true,
        'sort_order' => 0,
    ];

    public function save()
    {
        $this->validate([
            'formData.name_en' => 'required|string|max:255',
            'formData.price' => 'nullable|numeric|min:0',
        ]);

        Service::create($this->formData);

        session()->flash('success', 'Service created successfully');
        return $this->redirect(route('admin.services.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.services.create')
            ->layout('layouts.admin', ['title' => __('Create Service')]);
    }
}
