<?php

namespace App\Livewire\Admin\Offers;

use Livewire\Component;
use App\Models\Offer;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $offers = Offer::orderBy('created_at', 'desc')->paginate(15);

        return view('livewire.admin.offers.index', [
            'offers' => $offers,
        ])->layout('layouts.admin', ['title' => __('common.offers')]);
    }
}
