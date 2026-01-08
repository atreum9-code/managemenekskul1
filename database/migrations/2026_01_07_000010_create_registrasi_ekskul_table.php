<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registrasi_ekskul', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa');
            $table->foreignId('ekskul_id')->constrained('ekskul');
            $table->foreignId('jadwal_ekskul_id')->constrained('jadwal_ekskul');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();
            $table->unique(['siswa_id', 'ekskul_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrasi_ekskul');
    }
};
