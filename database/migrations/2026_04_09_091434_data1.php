<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data1', function (Blueprint $table) {
            $table->id();
            $table->float('suhu');
            $table->float('suhu_lingkungan');
            $table->float('acc_x');
            $table->float('acc_y');
            $table->float('acc_z');
            $table->timestamps(); // Ini otomatis mencatat waktu data masuk (created_at)
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data1');
    }
};
