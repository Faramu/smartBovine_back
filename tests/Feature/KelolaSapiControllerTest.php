<?php

namespace Tests\Feature;

use App\Models\Sapi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;

class KelolaSapiControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Path Menyimpan Sapi Baru Sukses
     */
    public function test_store_menyimpan_sapi_dengan_validasi_sukses()
    {
        $controller = app()->make(\App\Http\Controllers\Api\KelolaSapiController::class);
        
        $request = Request::create('/api/sapi', 'POST', [
            'nama_sapi' => 'Sapi Putih',
            'jenis_kelamin' => 'Jantan',
            'jenis_sapi' => 'Brahman',
            'umur_bulan' => 10,
            'berat_kg' => 250,
        ]);

        $response = $controller->store($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertDatabaseHas('sapi', [
            'nama_sapi' => 'Sapi Putih'
        ]);
    }

    /**
     * Whitebox Testing: Path if ($validator->fails())
     */
    public function test_store_gagal_jika_input_tidak_lengkap()
    {
        $controller = app()->make(\App\Http\Controllers\Api\KelolaSapiController::class);
        
        $request = Request::create('/api/sapi', 'POST', [
            'nama_sapi' => 'Sapi Putih',
            // Field wajib (jenis_kelamin, jenis_sapi) tidak disertakan
        ]);

        $response = $controller->store($request);

        $this->assertEquals(422, $response->getStatusCode());
        $this->assertStringContainsString('errors', $response->getContent());
    }

    /**
     * Whitebox Testing: Path if (!$sapi) pada show()
     */
    public function test_show_mengembalikan_404_jika_sapi_tidak_ada()
    {
        $controller = app()->make(\App\Http\Controllers\Api\KelolaSapiController::class);
        $response = $controller->show(99999); // ID fiktif

        $this->assertEquals(404, $response->getStatusCode());
        $this->assertStringContainsString('Data sapi tidak ditemukan', $response->getContent());
    }
}
