<?php

namespace App\Livewire\Admin\Faqs;

use Livewire\Component;
use App\Models\Faq;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $faqs = Faq::orderBy('sort_order')->paginate(15);

        return view('livewire.admin.faqs.index', [
            'faqs' => $faqs,
        ])->layout('layouts.admin', ['title' => __('common.faqs')]);
    }
}
