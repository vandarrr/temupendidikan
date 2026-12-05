
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_favorites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('library_id')
                ->constrained('libraries')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu pengguna hanya bisa memfavoritkan
            // perpustakaan yang sama satu kali.
            $table->unique(['user_id', 'library_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_favorites');
    }
};
