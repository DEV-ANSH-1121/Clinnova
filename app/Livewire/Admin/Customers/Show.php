<?php

namespace App\Livewire\Admin\Customers;

use Livewire\Component;
use App\Models\User;

class Show extends Component
{
    public User $user;

    public function mount(User $user)
    {
        $this->user = $user->load('appointments');
    }

    public function render()
    {
        return view('livewire.admin.customers.show')
            ->layout('layouts.admin', ['title' => __('Customer Details')]);
    }
}
