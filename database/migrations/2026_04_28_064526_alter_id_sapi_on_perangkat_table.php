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
        // 1. Bersihkan duplikat (jika ada sapi yang dipakai > 1 perangkat, set sisanya ke null)
        // Kita bypass SQL mode strict sebentar jika perlu, atau pakai logika PHP
        $duplicates = DB::select("
            SELECT id_sapi, MIN(id_perangkat) as keep_id
            FROM perangkat
            GROUP BY id_sapi
            HAVING COUNT(id_sapi) > 1
        ");
        
        foreach ($duplicates as $dup) {
            DB::table('perangkat')
                ->where('id_sapi', $dup->id_sapi)
                ->where('id_perangkat', '!=', $dup->keep_id)
                ->update(['id_sapi' => null]);
        }

        Schema::table('perangkat', function (Blueprint $table) {
            // Drop foreign key lama
            $table->dropForeign(['id_sapi']);
        });

        Schema::table('perangkat', function (Blueprint $table) {
            // Ubah jadi nullable
            $table->unsignedBigInteger('id_sapi')->nullable()->change();
            // Tambahkan unique
            $table->unique('id_sapi');
            // Tambahkan foreign key baru dengan SET NULL (jika sapi dihapus, perangkat jadi kosong, bukan ikut terhapus)
            $table->foreign('id_sapi')->references('id_sapi')->on('sapi')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('perangkat', function (Blueprint $table) {
            $table->dropForeign(['id_sapi']);
            $table->dropUnique(['id_sapi']);
        });

        Schema::table('perangkat', function (Blueprint $table) {
            $table->unsignedBigInteger('id_sapi')->nullable(false)->change();
            $table->foreign('id_sapi')->references('id_sapi')->on('sapi')->onDelete('cascade');
        });
    }
};
