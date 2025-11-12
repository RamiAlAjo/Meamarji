<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // English
            $table->string('title_en');
            $table->text('description_en');

            // Arabic
            $table->string('title_ar');
            $table->text('description_ar');

            $table->string('slug')->unique();           // e.g., "residential-architecture"
            $table->string('icon')->nullable();         // e.g., "bi-house-door"
            $table->integer('order')->default(0);       // 1, 2, 3...
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
