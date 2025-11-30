<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\AppointmentRepository;
use App\Repositories\Eloquent\DoctorRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AppointmentRepositoryInterface::class, function () {
            return new AppointmentRepository(new Appointment());
        });

        $this->app->bind(DoctorRepositoryInterface::class, function () {
            return new DoctorRepository(new Doctor());
        });

        $this->app->bind(UserRepositoryInterface::class, function () {
            return new UserRepository(new User());
        });
    }

    public function boot(): void
    {
        //
    }
}
