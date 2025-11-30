<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Appointments\Index as AppointmentsIndex;
use App\Livewire\Admin\Appointments\Show as AppointmentsShow;
use App\Livewire\Admin\Doctors\Index as DoctorsIndex;
use App\Livewire\Admin\Doctors\Create as DoctorsCreate;
use App\Livewire\Admin\Doctors\Edit as DoctorsEdit;
use App\Livewire\Admin\Staff\Index as StaffIndex;
use App\Livewire\Admin\Staff\Create as StaffCreate;
use App\Livewire\Admin\Staff\Edit as StaffEdit;
use App\Livewire\Admin\Customers\Index as CustomersIndex;
use App\Livewire\Admin\Customers\Show as CustomersShow;
use App\Livewire\Admin\Services\Index as ServicesIndex;
use App\Livewire\Admin\Services\Create as ServicesCreate;
use App\Livewire\Admin\Services\Edit as ServicesEdit;
use App\Livewire\Admin\Offers\Index as OffersIndex;
use App\Livewire\Admin\Offers\Create as OffersCreate;
use App\Livewire\Admin\Offers\Edit as OffersEdit;
use App\Livewire\Admin\Gallery\Index as GalleryIndex;
use App\Livewire\Admin\Faqs\Index as FaqsIndex;
use App\Livewire\Admin\Faqs\Create as FaqsCreate;
use App\Livewire\Admin\Faqs\Edit as FaqsEdit;
use App\Livewire\Admin\Banners\Index as BannersIndex;
use App\Livewire\Admin\Banners\Create as BannersCreate;
use App\Livewire\Admin\Banners\Edit as BannersEdit;
use App\Livewire\Admin\Settings;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    Route::get('appointments', AppointmentsIndex::class)->name('appointments.index');
    Route::get('appointments/{appointment}', AppointmentsShow::class)->name('appointments.show');

    Route::get('doctors', DoctorsIndex::class)->name('doctors.index');
    Route::get('doctors/create', DoctorsCreate::class)->name('doctors.create');
    Route::get('doctors/{doctor}/edit', DoctorsEdit::class)->name('doctors.edit');

    Route::get('staff', StaffIndex::class)->name('staff.index');
    Route::get('staff/create', StaffCreate::class)->name('staff.create');
    Route::get('staff/{user}/edit', StaffEdit::class)->name('staff.edit');

    Route::get('customers', CustomersIndex::class)->name('customers.index');
    Route::get('customers/{user}', CustomersShow::class)->name('customers.show');

    Route::get('services', ServicesIndex::class)->name('services.index');
    Route::get('services/create', ServicesCreate::class)->name('services.create');
    Route::get('services/{service}/edit', ServicesEdit::class)->name('services.edit');

    Route::get('offers', OffersIndex::class)->name('offers.index');
    Route::get('offers/create', OffersCreate::class)->name('offers.create');
    Route::get('offers/{offer}/edit', OffersEdit::class)->name('offers.edit');

    Route::get('gallery', GalleryIndex::class)->name('gallery.index');
    Route::get('gallery/categories', GalleryIndex::class)->name('gallery.categories.index');

    Route::get('faqs', FaqsIndex::class)->name('faqs.index');
    Route::get('faqs/create', FaqsCreate::class)->name('faqs.create');
    Route::get('faqs/{faq}/edit', FaqsEdit::class)->name('faqs.edit');

    Route::get('banners', BannersIndex::class)->name('banners.index');
    Route::get('banners/create', BannersCreate::class)->name('banners.create');
    Route::get('banners/{banner}/edit', BannersEdit::class)->name('banners.edit');

    Route::get('settings', Settings::class)->name('settings');
});
