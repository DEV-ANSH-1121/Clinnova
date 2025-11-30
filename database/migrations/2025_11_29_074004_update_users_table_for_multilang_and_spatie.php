<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('name_en')->after('id');
            $table->string('name_ar')->nullable()->after('name_en');
            $table->string('phone')->nullable()->after('email');
            $table->enum('gender', ['male', 'female'])->nullable()->after('phone');
            $table->date('dob')->nullable()->after('gender');
            $table->string('civil_id')->nullable()->after('dob');
            $table->string('profile_image')->nullable()->after('civil_id');
            $table->boolean('is_active')->default(true)->after('profile_image');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_ar', 'phone', 'gender', 'dob', 'civil_id', 'profile_image', 'is_active']);
            $table->string('name')->after('id');
        });
    }
};
