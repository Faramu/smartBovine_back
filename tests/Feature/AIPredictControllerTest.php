<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AIPredictControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Path Try - Response HTTP berhasil (Simulasi Flask AI nyala)
     */
    public function test_predict_berhasil_saat_ai_menyala()
    {
        // Mocking Http Client agar seolah-olah API Flask di port 5000 merespons
        Http::fake([
            'http://127.0.0.1:5000/predict' => Http::response([
                'status_kesehatan' => 'Sehat',
                'status_aktivitas' => 'Bergerak Aktif'
            ], 200),
        ]);

        $controller = app()->make(\App\Http\Controllers\AIPredictController::class);
        $request = \Illuminate\Http\Request::create('/predict', 'POST', [
            'suhu' => 38.5,
            'suhu_lingkungan' => 30.0,
            'lembap' => 60,
            'acc_x' => 1,
            'acc_y' => 2,
            'acc_z' => 9.8,
            'gyro_x' => 0.1,
            'gyro_y' => 0.1,
            'gyro_z' => 0.1,
        ]);
        
        $response = $controller->predict($request);
        
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Sehat', $response->getContent());
    }

    /**
     * Whitebox Testing: Path Catch - Exception saat API Python mati/time out
     */
    public function test_predict_masuk_ke_blok_catch_saat_error()
    {
        // Simulasi error koneksi (timeout/API mati)
        Http::fake(function ($request) {
            throw new \Illuminate\Http\Client\ConnectionException('Connection error');
        });

        $controller = app()->make(\App\Http\Controllers\AIPredictController::class);
        $request = \Illuminate\Http\Request::create('/predict', 'POST', [
            'suhu' => 38.5,
        ]);
        
        $response = $controller->predict($request);

        $this->assertEquals(500, $response->getStatusCode());
        $this->assertStringContainsString('API Python sedang mati atau gagal merespons', $response->getContent());
    }
}
