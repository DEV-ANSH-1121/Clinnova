<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('image_path');
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->json('meta')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::create('gallery_category_image', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_image_id')->constrained()->onDelete('cascade');
            $table->foreignId('gallery_category_id')->constrained()->onDelete('cascade');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['gallery_image_id', 'gallery_category_id'], 'gallery_img_cat_unique');
            $table->index(['gallery_category_id', 'sort_order'], 'gallery_cat_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_category_image');
        Schema::dropIfExists('gallery_images');
    }
};
