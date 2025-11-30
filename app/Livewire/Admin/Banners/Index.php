<?php

namespace App\Livewire\Admin\Banners;

use Livewire\Component;
use App\Models\Banner;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $banners = Banner::orderBy('sort_order')->paginate(15);

        return view('livewire.admin.banners.index', [
            'banners' => $banners,
        ])->layout('layouts.admin', ['title' => __('common.banners')]);
    }
}
