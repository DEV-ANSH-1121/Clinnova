<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name_en');
            $table->string('clinic_name_ar')->nullable();
            $table->string('logo')->nullable();
            $table->text('address_en')->nullable();
            $table->text('address_ar')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('about_us_en')->nullable();
            $table->text('about_us_ar')->nullable();
            $table->text('terms_en')->nullable();
            $table->text('terms_ar')->nullable();
            $table->text('privacy_policy_en')->nullable();
            $table->text('privacy_policy_ar')->nullable();
            $table->integer('appointment_reminder_days')->default(1); // Days before appointment
            $table->integer('follow_up_days')->default(30); // Days after consultation to show follow-up button
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
