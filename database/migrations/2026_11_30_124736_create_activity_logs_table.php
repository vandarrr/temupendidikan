
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // ID pengguna yang melakukan aktivitas
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Snapshot identitas pelaku agar riwayat tetap terbaca
            // meskipun akun pengguna dihapus.
            $table->string('actor_name');
            $table->string('actor_email')->nullable();

            // Jenis dan keterangan aktivitas
            $table->string('action');
            $table->text('description');

            // Data objek yang terkena aktivitas
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            // Informasi tambahan aktivitas
            $table->json('properties')->nullable();

            // Informasi perangkat dan jaringan
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
