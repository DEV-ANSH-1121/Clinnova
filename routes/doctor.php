<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Doctor\Dashboard;
use App\Livewire\Doctor\Appointments\Index as AppointmentsIndex;
use App\Livewire\Doctor\Appointments\Show as AppointmentsShow;
use App\Livewire\Doctor\Availability\Index as AvailabilityIndex;
use App\Livewire\Doctor\Services\Index as ServicesIndex;

Route::prefix('doctor')->name('doctor.')->middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('appointments', AppointmentsIndex::class)->name('appointments.index');
    Route::get('appointments/{appointment}', AppointmentsShow::class)->name('appointments.show');
    Route::get('availability', AvailabilityIndex::class)->name('availability.index');
    Route::get('services', ServicesIndex::class)->name('services.index');
});
