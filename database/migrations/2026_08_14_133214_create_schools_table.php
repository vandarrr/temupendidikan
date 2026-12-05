<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {

            $table->id();

            // Identitas sekolah
            $table->string('name');

            // Jenjang pendidikan
            $table->enum('level', [
                'TK',
                'SD',
                'SMP',
                'SMA',
                'SMK',
                'UNIVERSITAS'
            ]);

            // Status sekolah
            $table->enum('status', [
                'NEGERI',
                'SWASTA'
            ]);

            // Wilayah
            $table->foreignId('city_id')
                ->constrained('cities')
                ->cascadeOnDelete();

            $table->foreignId('district_id')
                ->constrained('districts')
                ->cascadeOnDelete();

            $table->foreignId('village_id')
                ->constrained('villages')
                ->cascadeOnDelete();

            // Informasi sekolah
            $table->string('photo')->nullable();

            $table->text('address')->nullable();

            $table->string('google_maps')->nullable();

            $table->string('website')->nullable();

            $table->text('description')->nullable();

            $table->string('accreditation')
                ->nullable();

            // Lokasi
            $table->decimal(
                'latitude',
                10,
                7
            )->nullable();

            $table->decimal(
                'longitude',
                10,
                7
            )->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};