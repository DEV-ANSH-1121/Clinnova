<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('action'); // requested, approved, rejected, scheduled, consulted, doctor_replaced, report_uploaded, follow_up_added, staff_assigned, staff_unassigned
            $table->json('payload')->nullable(); // Additional data like old_doctor_id, new_doctor_id, etc.
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['appointment_id', 'created_at']);
            $table->index('user_id');
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_logs');
    }
};
