<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->foreignId('service_id')->nullable();
            $table->enum('type', ['initial_consultation', 'follow_up'])->default('initial_consultation');
            $table->date('requested_date');
            $table->enum('requested_slot', ['morning', 'afternoon', 'evening'])->nullable();
            $table->date('scheduled_date')->nullable();
            $table->time('scheduled_time')->nullable();
            $table->enum('status', ['requested', 'approved', 'rejected', 'consulted', 'follow_up', 'cancelled'])->default('requested');
            $table->text('reason')->nullable(); // Patient's reason/concern
            $table->text('rejection_reason')->nullable();
            $table->text('treatment_summary')->nullable();
            $table->json('meta')->nullable(); // Additional metadata
            $table->json('assigned_staff_ids')->nullable(); // Array of staff user IDs
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index(['doctor_id', 'status']);
            $table->index(['scheduled_date', 'scheduled_time']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
