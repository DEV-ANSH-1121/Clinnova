<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Staff\Dashboard;
use App\Livewire\Staff\Appointments\Index as AppointmentsIndex;
use App\Livewire\Staff\Appointments\Show as AppointmentsShow;

Route::prefix('staff')->name('staff.')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('appointments', AppointmentsIndex::class)->name('appointments.index');
    Route::get('appointments/{appointment}', AppointmentsShow::class)->name('appointments.show');
});
