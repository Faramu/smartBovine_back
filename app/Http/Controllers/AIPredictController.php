<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIPredictController extends Controller
{
    public function predict(Request $request)
    {
        // ✅ FIX: Ambil semua data sensor (tidak ada lagi yang dummy)
        $suhu = $request->input('suhu', 0);
        $suhu_lingkungan = $request->input('suhu_lingkungan', 0); // ← dari sensor MLX (ambient)
        $lembap = $request->input('lembap', 0);           // ← dari sensor DHT22
        $acc_x = $request->input('acc_x', 0);
        $acc_y = $request->input('acc_y', 0);
        $acc_z = $request->input('acc_z', 0);
        $gyro_x = $request->input('gyro_x', 0);
        $gyro_y = $request->input('gyro_y', 0);
        $gyro_z = $request->input('gyro_z', 0);

        try {
            // ✅ FIX: Tambah timeout 3 detik agar tidak nunggu lama kalau AI lambat
            $response = Http::timeout(3)->post('http://127.0.0.1:5000/predict', [
                'suhu' => $suhu,
                'suhu_lingkungan' => $suhu_lingkungan,
                'lembap' => $lembap,
                'acc_x' => $acc_x,
                'acc_y' => $acc_y,
                'acc_z' => $acc_z,
                'gyro_x' => $gyro_x,
                'gyro_y' => $gyro_y,
                'gyro_z' => $gyro_z,
            ]);

            $result = $response->json();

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
