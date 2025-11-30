<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\Service;
use App\Models\ClinicSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Specializations
        $specializations = [
            ['name_en' => 'Orthodontist', 'name_ar' => 'أخصائي تقويم الأسنان'],
            ['name_en' => 'Endodontist', 'name_ar' => 'أخصائي علاج الجذور'],
            ['name_en' => 'Periodontist', 'name_ar' => 'أخصائي أمراض اللثة'],
            ['name_en' => 'Oral Surgeon', 'name_ar' => 'جراح الفم'],
            ['name_en' => 'Pediatric Dentist', 'name_ar' => 'طبيب أسنان الأطفال'],
        ];

        foreach ($specializations as $spec) {
            Specialization::create($spec);
        }

        // Create Admin User
        $admin = User::create([
            'name_en' => 'Admin User',
            'name_ar' => 'مستخدم المسؤول',
            'email' => 'admin@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create Doctor User
        $doctorUser = User::create([
            'name_en' => 'Dr. John Smith',
            'name_ar' => 'د. جون سميث',
            'email' => 'doctor@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567891',
            'gender' => 'male',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $doctorUser->assignRole('doctor');

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialization_id' => Specialization::first()->id,
            'experience_years' => 10,
            'default_fee' => 100.00,
            'bio_en' => 'Experienced orthodontist with expertise in braces and aligners.',
            'bio_ar' => 'أخصائي تقويم أسنان ذو خبرة في الأقواس والمحاذاة.',
            'is_active' => true,
        ]);

        // Create Staff User
        $staff = User::create([
            'name_en' => 'Jane Doe',
            'name_ar' => 'جين دو',
            'email' => 'staff@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567892',
            'gender' => 'female',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $staff->assignRole('staff');

        // Create Customer User
        $customer = User::create([
            'name_en' => 'Customer User',
            'name_ar' => 'مستخدم العميل',
            'email' => 'customer@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567893',
            'gender' => 'male',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $customer->assignRole('customer');

        // Create Services
        $services = [
            [
                'name_en' => 'Teeth Cleaning',
                'name_ar' => 'تنظيف الأسنان',
                'description_en' => 'Professional teeth cleaning service',
                'description_ar' => 'خدمة تنظيف الأسنان الاحترافية',
                'price' => 50.00,
            ],
            [
                'name_en' => 'Root Canal',
                'name_ar' => 'علاج الجذور',
                'description_en' => 'Root canal treatment',
                'description_ar' => 'علاج قناة الجذر',
                'price' => 200.00,
            ],
            [
                'name_en' => 'Teeth Whitening',
                'name_ar' => 'تبييض الأسنان',
                'description_en' => 'Professional teeth whitening',
                'description_ar' => 'تبييض الأسنان الاحترافي',
                'price' => 150.00,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create Clinic Settings
        ClinicSetting::create([
            'clinic_name_en' => 'Dental Clinic',
            'clinic_name_ar' => 'عيادة الأسنان',
            'phone' => '+1234567890',
            'email' => 'info@clinic.com',
            'appointment_reminder_days' => 1,
            'follow_up_days' => 30,
        ]);

        $this->command->info('Demo data created successfully!');
        $this->command->info('Admin: admin@clinic.com / password');
        $this->command->info('Doctor: doctor@clinic.com / password');
        $this->command->info('Staff: staff@clinic.com / password');
        $this->command->info('Customer: customer@clinic.com / password');
    }
}
