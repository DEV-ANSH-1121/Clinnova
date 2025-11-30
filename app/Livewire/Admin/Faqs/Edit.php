<?php

namespace App\Livewire\Admin\Faqs;

use Livewire\Component;
use App\Models\Faq;

class Edit extends Component
{
    public Faq $faq;

    public array $formData = [];

    public function mount(Faq $faq)
    {
        $this->faq = $faq;

        $this->formData = [
            'question_en' => $faq->question_en,
            'question_ar' => $faq->question_ar,
            'answer_en' => $faq->answer_en,
            'answer_ar' => $faq->answer_ar,
            'is_active' => $faq->is_active,
            'sort_order' => $faq->sort_order,
        ];
    }

    public function save()
    {
        $this->validate([
            'formData.question_en' => 'required|string|max:255',
            'formData.answer_en' => 'required|string',
        ]);

        $this->faq->update($this->formData);

        session()->flash('success', 'FAQ updated successfully');
        return $this->redirect(route('admin.faqs.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.faqs.edit')
            ->layout('layouts.admin', ['title' => __('Edit FAQ')]);
    }
}
