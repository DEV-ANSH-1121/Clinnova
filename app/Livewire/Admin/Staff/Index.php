<?php

namespace App\Livewire\Admin\Staff;

use Livewire\Component;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function render(UserRepositoryInterface $userRepo)
    {
        $staff = $userRepo->paginate(15, ['role' => 'staff', 'search' => $this->search]);

        return view('livewire.admin.staff.index', [
            'staff' => $staff,
        ])->layout('layouts.admin', ['title' => __('common.staff')]);
    }
}
