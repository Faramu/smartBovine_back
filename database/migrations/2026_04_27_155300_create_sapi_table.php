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
        Schema::create('sapi', function (Blueprint $table) {
            $table->id('id_sapi');
            $table->string('nama_sapi')->nullable();                 // opsional
            $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
            $table->enum('jenis_sapi', [
                'Limosin',
                'Simmental',
                'Brahman',
                'Bali',
                'Madura',
                'PO',             // Peranakan Ongole
                'Angus',
                'Hereford',
                'Brahman Cross',
                'Aceh',
            ]);
            $table->integer('umur_bulan');
            $table->decimal('berat_kg', 8, 2)->nullable();           // opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sapi');
    }
};
