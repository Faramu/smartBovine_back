<?php

namespace Tests\Feature;

use App\Models\Perangkat;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;

class PerangkatControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Path Simpan Perangkat Sukses
     */
    public function test_store_perangkat_berhasil()
    {
        $controller = app()->make(\App\Http\Controllers\Api\PerangkatController::class);
        
        $request = Request::create('/api/perangkat', 'POST', [
            'id_perangkat' => 'DEV-TEST-001',
            'status_alat' => 'Aktif',
            'rekam_data' => 'Aktif',
        ]);

        $response = $controller->store($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertDatabaseHas('perangkat', [
            'id_perangkat' => 'DEV-TEST-001'
        ]);
    }

    /**
     * Whitebox Testing: Path Validasi Gagal if ($validator->fails())
     */
    public function test_store_perangkat_gagal_validasi()
    {
        $controller = app()->make(\App\Http\Controllers\Api\PerangkatController::class);
        
        $request = Request::create('/api/perangkat', 'POST', [
            'id_perangkat' => '', // Kosong, harusnya gagal
        ]);

        $response = $controller->store($request);

        $this->assertEquals(422, $response->getStatusCode());
    }

    /**
     * Whitebox Testing: Path Hapus Perangkat Sukses
     */
    public function test_destroy_menghapus_perangkat()
    {
        $perangkat = Perangkat::create([
            'id_perangkat' => 'DEV-TEST-002',
            'status_alat' => 'Aktif',
            'rekam_data' => 'Aktif',
        ]);

        $controller = app()->make(\App\Http\Controllers\Api\PerangkatController::class);
        $response = $controller->destroy('DEV-TEST-002');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertDatabaseMissing('perangkat', [
            'id_perangkat' => 'DEV-TEST-002'
        ]);
    }
}
