<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Geofencing;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class GeofencingController extends Controller
{
    /**
     * Tampilkan konfigurasi geofencing yang aktif (id_pagar = 1 as default)
     */
    public function index()
    {
        $geofence = Geofencing::first();
        if ($geofence) {
            return response()->json([
                'success' => true,
                'data' => $geofence
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Belum ada data geofencing'
        ], 404);
    }

    /**
     * Update atau Buat konfigurasi geofencing
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|numeric',
        ]);

        // Karena umumnya kita hanya butuh 1 pagar utama, kita update id 1 atau create jika belum ada.
        $geofence = Geofencing::first();
        if (!$geofence) {
            $geofence = new Geofencing();
        }

        if ($request->has('nama_area')) {
            $geofence->nama_area = $request->nama_area;
        }
        $geofence->latitude = $request->latitude;
        $geofence->longitude = $request->longitude;
        $geofence->radius = $request->radius;
        $geofence->save();

        // Sync ke Firebase Realtime Database
        try {
            $database = app('firebase.database');
            
            // Konversi dari Firebase -> konfig_kandang
            $database->getReference('konfig_kandang')->set([
                'lat_pusat' => $geofence->latitude,
                'lng_pusat' => $geofence->longitude,
                'radius_km' => $geofence->radius
            ]);

        } catch (\Exception $e) {
            // Jika gagal sync firebase, tetap kembalikan success untuk mysql
            return response()->json([
                'success' => true,
                'message' => 'Data tersimpan ke MySQL, namun sinkronisasi Firebase gagal: ' . $e->getMessage(),
                'data' => $geofence
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Geofencing berhasil disimpan dan disinkronkan ke Firebase',
            'data' => $geofence
        ]);
    }
}
