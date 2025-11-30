<?php

namespace App\Livewire\Admin\Customers;

use Livewire\Component;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function render(UserRepositoryInterface $userRepo)
    {
        $customers = $userRepo->paginate(15, ['role' => 'customer', 'search' => $this->search]);

        return view('livewire.admin.customers.index', [
            'customers' => $customers,
        ])->layout('layouts.admin', ['title' => __('common.customers')]);
    }
}
