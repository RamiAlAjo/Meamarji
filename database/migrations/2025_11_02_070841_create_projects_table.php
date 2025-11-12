<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Multilingual
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('short_description_en')->nullable();
            $table->text('short_description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            // SEO
            $table->string('slug')->unique();

            // Image
            $table->string('image_path');
            $table->string('image_alt_en')->nullable();
            $table->string('image_alt_ar')->nullable();

            // Relationship (one project → many categories)
            // We'll use a pivot table: project_category

            // Extra
            $table->string('location_en')->nullable();
            $table->string('location_ar')->nullable();
            $table->year('year_completed')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // Pivot table: project_category
        Schema::create('project_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['project_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_category');
        Schema::dropIfExists('projects');
    }
};
