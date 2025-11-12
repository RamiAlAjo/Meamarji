<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('about_banner_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->nullable();        // Banner title (English)
            $table->string('title_ar')->nullable();        // Banner title (Arabic)
            $table->string('button_text_en')->nullable();  // Button text (English)
            $table->string('button_text_ar')->nullable();  // Button text (Arabic)
            $table->string('highlight_en')->nullable();
            $table->string('highlight_ar')->nullable();
            $table->string('button_link')->nullable();     // e.g. "#contact" or a URL
            $table->string('background_image')->nullable(); // Path to background image
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_banner_sections');
    }
};
