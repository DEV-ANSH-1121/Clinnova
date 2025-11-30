<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // appointments_enabled, gallery_enabled, reports_enabled, offers_enabled
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->json('enabled_for_roles')->nullable(); // ['admin', 'doctor', 'staff']
            $table->timestamps();

            $table->unique('name');
            $table->index('is_enabled');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
