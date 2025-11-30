<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Appointments
            'view_appointments',
            'create_appointments',
            'edit_appointments',
            'delete_appointments',
            'approve_appointments',
            'reject_appointments',
            'assign_staff_appointments',
            'replace_doctor_appointments',

            // Doctors
            'view_doctors',
            'create_doctors',
            'edit_doctors',
            'delete_doctors',

            // Staff
            'view_staff',
            'create_staff',
            'edit_staff',
            'delete_staff',

            // Customers
            'view_customers',
            'edit_customers',
            'delete_customers',

            // Services
            'view_services',
            'create_services',
            'edit_services',
            'delete_services',

            // Offers
            'view_offers',
            'create_offers',
            'edit_offers',
            'delete_offers',

            // Gallery
            'view_gallery',
            'create_gallery',
            'edit_gallery',
            'delete_gallery',

            // FAQs
            'view_faqs',
            'create_faqs',
            'edit_faqs',
            'delete_faqs',

            // Banners
            'view_banners',
            'create_banners',
            'edit_banners',
            'delete_banners',

            // Reports
            'view_reports',
            'upload_reports',
            'delete_reports',

            // Settings
            'view_settings',
            'edit_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $doctorRole = Role::create(['name' => 'doctor']);
        $staffRole = Role::create(['name' => 'staff']);
        $customerRole = Role::create(['name' => 'customer']);

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Assign permissions to doctor
        $doctorRole->givePermissionTo([
            'view_appointments',
            'edit_appointments',
            'view_doctors',
            'view_customers',
            'view_services',
            'view_reports',
        ]);

        // Assign permissions to staff
        $staffRole->givePermissionTo([
            'view_appointments',
            'view_customers',
            'view_reports',
            'upload_reports',
        ]);
    }
}
