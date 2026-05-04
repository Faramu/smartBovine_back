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
        Schema::create('geofencing', function (Blueprint $table) {
            $table->id('id_pagar');
            $table->string('nama_area')->default('Kandang Utama');
            $table->double('latitude', 15, 8);
            $table->double('longitude', 15, 8);
            $table->double('radius')->comment('Radius dalam kilometer atau meter');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('geofencing');
    }
};
