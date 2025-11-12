<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('our_mission_with_stats', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            $table->string('image_left')->nullable();
            $table->string('image_right')->nullable();

            $table->integer('years')->default(10);

            // JSON column – stores an array of stats
            $table->json('stats')->nullable();
            $table->string('stats_title_en')->nullable();
            $table->string('stats_title_ar')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('our_mission_with_stats');
    }
};
