<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat', function (Blueprint $table) {
            $table->string('id_perangkat')->primary(); // Pakai string karena ID alat IoT biasanya berupa teks (contoh: ESP32-01)
            $table->unsignedBigInteger('id_sapi');
            $table->enum('status_alat', ['Aktif', 'Non Aktif'])->default('Aktif');
            $table->enum('rekam_data', ['Aktif', 'Non Aktif'])->default('Aktif');
            $table->timestamps();

            // Foreign key relation ke tabel sapi (id_sapi)
            $table->foreign('id_sapi')->references('id_sapi')->on('sapi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat');
    }
};
