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
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();

            // User yang menyimpan favorit
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Sekolah yang difavoritkan
            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu user tidak bisa menyimpan sekolah yang sama dua kali
            $table->unique(['user_id', 'school_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};