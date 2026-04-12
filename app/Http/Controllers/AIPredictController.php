<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIPredictController extends Controller
{
    public function predict(Request $request)
    {
        // Langsung tangkap data yang dikirim oleh aplikasi Flutter
        // Jika tidak ada data yang dikirim, nilai default-nya adalah 0
        $suhu = $request->input('suhu', 0);
        $acc_x = $request->input('acc_x', 0);
        $acc_y = $request->input('acc_y', 0);
        $acc_z = $request->input('acc_z', 0);

        try {
            // Oper angkanya langsung ke AI API Python
            $response = Http::post('http://127.0.0.1:5000/predict', [
                'suhu' => $suhu,
                'suhu_lingkungan' => 30, // Data dummy atau ganti inputan juga
                'lembap' => 60,          // Data dummy atau ganti inputan juga
                'acc_x' => $acc_x,
                'acc_y' => $acc_y,
                'acc_z' => $acc_z,
                'gyro_x' => 0,
                'gyro_y' => 0,
                'gyro_z' => 0,
            ]);

            $result = $response->json();

            // Kembalikan hasilnya ke Flutter
            return response()->json([
                'status' => 'success',
                'status_kesehatan' => $result['status_kesehatan'] ?? 'Tidak diketahui',
                'status_aktivitas' => $result['status_aktivitas'] ?? 'Tidak diketahui',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'API Python sedang mati atau gagal merespons',
            ], 500);
        }
    }
}
