<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('coba_gps', function (Blueprint $table) {
        $table->id();
        $table->string('device_name'); // Nama perangkat atau identitas sapi sementara
        // Menggunakan decimal(10,8) dan (11,8) untuk akurasi koordinat GPS yang presisi
        $table->decimal('latitude', 10, 8);
        $table->decimal('longitude', 11, 8);
        $table->string('keterangan')->nullable(); // Misal: "Sapi lagi makan" atau "Sapi tidur"
        $table->timestamps(); // Ini akan otomatis buat created_at dan updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coba_gps');
    }
};
