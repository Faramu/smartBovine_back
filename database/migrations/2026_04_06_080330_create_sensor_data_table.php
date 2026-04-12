<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sensor_data', function (Blueprint $table) {
            $table->id();
            $table->string('device')->default('sapi_1');
            $table->float('suhu')->nullable();
            $table->float('suhu_lingkungan')->nullable();
            $table->float('lembap')->nullable();
            $table->float('acc_x')->nullable();
            $table->float('acc_y')->nullable();
            $table->float('acc_z')->nullable();
            $table->float('gyro_x')->nullable();
            $table->float('gyro_y')->nullable();
            $table->float('gyro_z')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_data');
    }
};
