<?php

namespace Tests\Feature;

use App\Models\Geofencing;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GeofencingControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Path 1 (Geofence Ditemukan -> kembalikan sukses)
     */
    public function test_index_mengembalikan_data_jika_ada()
    {
        Geofencing::create([
            'nama_area' => 'Kandang A',
            'latitude' => -7.12345,
            'longitude' => 112.12345,
            'radius' => 5,
        ]);

        $controller = app()->make(\App\Http\Controllers\Api\GeofencingController::class);
        $response = $controller->index();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Kandang A', $response->getContent());
    }

    /**
     * Whitebox Testing: Path 2 (Geofence Tidak Ditemukan -> kembalikan 404)
     */
    public function test_index_mengembalikan_404_jika_kosong()
    {
        // Kosongkan tabel geofencing sementara untuk test ini
        Geofencing::truncate();

        $controller = app()->make(\App\Http\Controllers\Api\GeofencingController::class);
        $response = $controller->index();

        $this->assertEquals(404, $response->getStatusCode());
        $this->assertStringContainsString('Belum ada data geofencing', $response->getContent());
    }
}
