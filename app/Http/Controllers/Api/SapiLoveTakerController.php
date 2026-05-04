<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Data1;
use App\Models\LokasiSapi1;

class SapiLoveTakerController extends Controller
{
    public function handle(Request $request)
    {
        // 1. Tangkap semua data JSON mentah dari ESP32
        $payload = $request->all();

        // (Opsional) Simpan ke database MySQL lokal jika dibutuhkan
        // Kita pecah datanya ke tabel Data1 dan LokasiSapi1
        try {
            if (isset($payload['suhu']) && isset($payload['acc_x'])) {
                Data1::create([
                    'id_perangkat' => $payload['id_sapi'] ?? '1',
                    'suhu' => $payload['suhu'],
                    'suhu_lingkungan' => $payload['suhu_lingkungan'] ?? 0,
                    'acc_x' => $payload['acc_x'],
                    'acc_y' => $payload['acc_y'],
                    'acc_z' => $payload['acc_z'],
                ]);
            }

            if (isset($payload['latitude']) && isset($payload['longitude'])) {
                LokasiSapi1::create([
                    'device' => 'Sapi-' . ($payload['id_sapi'] ?? '1'),
                    'latitude' => $payload['latitude'],
                    'longitude' => $payload['longitude'],
                    'kmph' => 0, // Default atau bisa dihitung/dikirim dari ESP32
                ]);
            }
        } catch (\Exception $e) {
            // Abaikan error MySQL agar proses Firebase tetap berjalan, atau log error-nya
            \Log::error("Gagal simpan data lokal: " . $e->getMessage());
        }

        // 2. Siapkan URL Firebase dan Auth
        // Menyesuaikan id_sapi dari payload (jika id_sapi=1, maka sapi_1.json)
        $idSapi = $payload['id_sapi'] ?? '1';
        $firebaseUrl = 'https://smartsapi-default-rtdb.asia-southeast1.firebasedatabase.app/sapi_' . $idSapi . '.json';
        $authKey = 'AIzaSyBAvqKUiVFdlBOL5LBI6fA_qTz2H6J7NAQ';

        // 3. Teruskan data ke Firebase menggunakan metode PATCH (HTTPS)
        $response = Http::patch($firebaseUrl . '?auth=' . $authKey, $payload);

        // 4. Cek apakah berhasil mendarat di Firebase
        if ($response->successful()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data dari ESP32 berhasil diterima dan di-relay ke Firebase'
            ], 200);
        }

        // 5. Jika ditolak oleh Firebase
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal meneruskan data ke Firebase',
            'details' => $response->body()
        ], $response->status());
    }
}
