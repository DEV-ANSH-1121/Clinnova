<?php

namespace App\Livewire\Admin\Faqs;

use Livewire\Component;
use App\Models\Faq;

class Create extends Component
{
    public array $formData = [
        'question_en' => '',
        'question_ar' => '',
        'answer_en' => '',
        'answer_ar' => '',
        'is_active' => true,
        'sort_order' => 0,
    ];

    public function save()
    {
        $this->validate([
            'formData.question_en' => 'required|string|max:255',
            'formData.answer_en' => 'required|string',
        ]);

        Faq::create($this->formData);

        session()->flash('success', 'FAQ created successfully');
        return $this->redirect(route('admin.faqs.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.faqs.create')
            ->layout('layouts.admin', ['title' => __('Create FAQ')]);
    }
}
