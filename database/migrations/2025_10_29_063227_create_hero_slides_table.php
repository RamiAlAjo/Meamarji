<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();

            // Bilingual fields
            $table->string('title_en'); // e.g. "Built for Life"
            $table->string('title_ar'); // e.g. Arabic version of title

            $table->string('subtitle_en')->nullable(); // e.g. "Designed with Vision"
            $table->string('subtitle_ar')->nullable(); // Arabic version

            // Description (optional — can also be multilingual if needed)
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            // Media and display
            $table->string('image_path'); // local path or URL
            $table->integer('order')->default(0); // carousel order
            $table->boolean('is_active')->default(true); // visible or not

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
