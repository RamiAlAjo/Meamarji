<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('video_gallery', function (Blueprint $table) {
            $table->id();

            $table->foreignId('video_album_id')
                ->constrained('video_albums')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Video file (stored in storage/app/public/videos)
            $table->string('video')->nullable(); // e.g., videos/abc123.mp4

            // OR external URL (YouTube, Vimeo)
            $table->text('video_url')->nullable();

            // Thumbnail (auto-generated or uploaded)
            $table->string('thumbnail')->nullable();

            // Multilingual
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            // Metadata
            $table->unsignedBigInteger('filesize')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('duration')->nullable(); // seconds

            // Visibility & order
            $table->boolean('status')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['video_album_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_gallery');
    }
};
