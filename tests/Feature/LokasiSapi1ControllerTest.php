<?php

namespace Tests\Feature;

use App\Models\LokasiSapi1;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;

class LokasiSapi1ControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Path index() dan latest() (Skenario data berhasil diambil)
     */
    public function test_index_dan_latest_mengambil_data()
    {
        $lokasi = new LokasiSapi1();
        $lokasi->device = 'GPS-001';
        $lokasi->latitude = -7.1111;
        $lokasi->longitude = 112.2222;
        $lokasi->kmph = 5.5;
        $lokasi->created_at = now()->addDays(1); // Modifikasi paksa agar menjadi data paling baru
        $lokasi->save();

        $controller = app()->make(\App\Http\Controllers\LokasiSapi1Controller::class);
        
        // Test Index
        $responseIndex = $controller->index();
        $this->assertEquals(200, $responseIndex->getStatusCode());
        $this->assertStringContainsString('GPS-001', $responseIndex->getContent());

        // Test Latest
        $responseLatest = $controller->latest();
        $this->assertEquals(200, $responseLatest->getStatusCode());
        $this->assertStringContainsString('GPS-001', $responseLatest->getContent());
    }

    /**
     * Whitebox Testing: Path store() dengan validasi sukses
     */
    public function test_store_lokasi_sukses()
    {
        $controller = app()->make(\App\Http\Controllers\LokasiSapi1Controller::class);
        $request = Request::create('/api/lokasi-sapi-1', 'POST', [
            'device' => 'GPS-002',
            'latitude' => -7.2222,
            'longitude' => 112.3333,
            'kmph' => 1.2,
        ]);

        $response = $controller->store($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertDatabaseHas('lokasi_sapi_1', [ // Asumsi nama tabel lokasi_sapi_1
            'device' => 'GPS-002',
            'latitude' => -7.2222
        ]);
    }

    /**
     * Whitebox Testing: Path store() dengan validasi gagal (Latitude di luar batas)
     */
    public function test_store_lokasi_gagal_karena_validasi()
    {
        $controller = app()->make(\App\Http\Controllers\LokasiSapi1Controller::class);
        $request = Request::create('/api/lokasi-sapi-1', 'POST', [
            'device' => 'GPS-003',
            'latitude' => 100, // Error: Nilai latitude maksimal 90
            'longitude' => 112.3333,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $controller->store($request);
    }
    
    /**
     * Whitebox Testing: Path destroy() data dihapus
     */
    public function test_destroy_menghapus_lokasi()
    {
        $lokasi = LokasiSapi1::create([
            'device' => 'GPS-004',
            'latitude' => -7.4444,
            'longitude' => 112.4444,
        ]);

        $controller = app()->make(\App\Http\Controllers\LokasiSapi1Controller::class);
        $response = $controller->destroy($lokasi);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Data dihapus.', $response->getContent());
    }
}
