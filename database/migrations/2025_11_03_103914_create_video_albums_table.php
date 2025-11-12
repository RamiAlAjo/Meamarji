<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('video_albums', function (Blueprint $table) {
            $table->id();
            $table->string('cover_image')->nullable(); // Optional cover

            $table->string('album_name_en')->nullable();
            $table->string('album_name_ar')->nullable();
            $table->text('album_description_en')->nullable();
            $table->text('album_description_ar')->nullable();

            $table->boolean('status')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_albums');
    }
};