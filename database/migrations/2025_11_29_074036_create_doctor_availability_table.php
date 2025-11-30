<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->year('year');
            $table->json('availability_data'); // Full year availability with working days, breaks, exceptions
            /*
             * Structure:
             * {
             *   "working_days": {
             *     "monday": {"enabled": true, "start": "09:00", "end": "17:00", "breaks": [{"start": "13:00", "end": "14:00"}]},
             *     "tuesday": {...},
             *     ...
             *   },
             *   "exceptions": [
             *     {"date": "2025-12-25", "type": "holiday", "reason": "Christmas"},
             *     {"date": "2025-12-26", "type": "unavailable", "hours": ["10:00-12:00"]}
             *   ]
             * }
             */
            $table->timestamps();
            
            $table->unique(['doctor_id', 'year']);
            $table->index('doctor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_availability');
    }
};
