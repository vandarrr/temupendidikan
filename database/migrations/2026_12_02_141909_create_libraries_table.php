
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libraries', function (Blueprint $table) {
            $table->id();

            // Informasi perpustakaan
            $table->string('name');
            $table->text('address');

            // Informasi lokasi
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('google_maps_url')->nullable();

            // Informasi kontak dan operasional
            $table->string('phone', 30)->nullable();
            $table->string('website')->nullable();
            $table->string('opening_hours')->nullable();

            // Informasi tambahan
            $table->string('photo')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libraries');
    }
};
