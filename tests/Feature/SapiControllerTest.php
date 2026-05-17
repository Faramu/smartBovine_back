<?php

namespace Tests\Feature;

use App\Models\Data1;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;

class SapiControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Skenario Path if ($simpan)
     */
    public function test_store_berhasil_menyimpan_data_sensor()
    {
        $controller = app()->make(\App\Http\Controllers\Api\SapiController::class);
        
        $request = Request::create('/api/sapi-sensor', 'POST', [
            'id_perangkat' => 'DEV-SENSOR-01',
            'suhu' => 38.5,
            'suhu_lingkungan' => 30.0,
            'acc_x' => 1.5,
            'acc_y' => 0.5,
            'acc_z' => 9.8,
        ]);

        $response = $controller->store($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertStringContainsString('success', $response->getContent());
        $this->assertDatabaseHas('data1', [ // Sesuai dengan nama tabel model Data1
            'id_perangkat' => 'DEV-SENSOR-01'
        ]);
    }

    /**
     * Whitebox Testing: Skenario if ($isBergerak) pada fungsi aktivitas()
     */
    public function test_aktivitas_menghitung_pergerakan()
    {
        // Buat data dummy yang melewati threshold aktivitas (acc_x > 2)
        Data1::create([
            'id_perangkat' => 'DEV-SENSOR-02',
            'suhu' => 39.0,
            'suhu_lingkungan' => 31.0,
            'acc_x' => 5.0, // Melebihi threshold abs() > 2
            'acc_y' => 0.0,
            'acc_z' => 9.8,
        ]);

        $controller = app()->make(\App\Http\Controllers\Api\SapiController::class);
        $request = Request::create('/api/sapi/aktivitas', 'GET', [
            'id_perangkat' => 'DEV-SENSOR-02'
        ]);

        $response = $controller->aktivitas($request);

        $this->assertEquals(200, $response->getStatusCode());
        
        // Memastikan cabang logika "Bergerak Aktif" dijalankan
        $this->assertStringContainsString('Bergerak Aktif', $response->getContent());
    }

    /**
     * Whitebox Testing: Skenario pengecekan Riwayat Suhu (history)
     */
    public function test_history_mengembalikan_riwayat_suhu()
    {
        // Buat data riwayat suhu dummy
        Data1::create([
            'id_perangkat' => 'DEV-SENSOR-03',
            'suhu' => 38.5,
            'suhu_lingkungan' => 30.0,
            'acc_x' => 0.0,
            'acc_y' => 0.0,
            'acc_z' => 9.8,
        ]);

        $controller = app()->make(\App\Http\Controllers\Api\SapiController::class);
        $request = Request::create('/api/sapi/history', 'GET', [
            'id_perangkat' => 'DEV-SENSOR-03',
            'period' => 'default'
        ]);

        $response = $controller->history($request);

        $this->assertEquals(200, $response->getStatusCode());
        
        // Memastikan nilai suhu 38.5 berhasil ditarik dan dirender ke dalam response
        $this->assertStringContainsString('38.5', $response->getContent());
    }
}
