<?php

namespace App\Livewire\Admin\Services;

use Livewire\Component;
use App\Models\Service;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $services = Service::orderBy('sort_order')->paginate(15);

        return view('livewire.admin.services.index', [
            'services' => $services,
        ])->layout('layouts.admin', ['title' => __('common.services')]);
    }
}
