<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; // TAMBAHKAN BARIS INI
use Illuminate\Http\Request;
use App\Models\Data1; // Import modelnya

class SapiController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data (opsional tapi disarankan)
        $validated = $request->validate([
            'id_perangkat' => 'nullable|string|max:255',
            'suhu' => 'required|numeric',
            'suhu_lingkungan' => 'required|numeric',
            'acc_x' => 'required|numeric',
            'acc_y' => 'required|numeric',
            'acc_z' => 'required|numeric',
        ]);

        // Simpan ke database
        $simpan = Data1::create($validated);

        // Bersihkan data yang lebih lama dari 7 hari
        Data1::where('created_at', '<', now()->subDays(7))->delete();

        if ($simpan) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data Sapi Berhasil Disimpan ke MySQL'
            ], 201);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal simpan data'
            ], 500);
        }
    }

    // Tambahkan ini di SapiController.php

    public function history(Request $request)
    {
        $period = $request->query('period', 'default'); // default, 1hour, 1day
        $id_perangkat = $request->query('id_perangkat');

        $query = Data1::orderBy('created_at', 'desc');

        if ($id_perangkat) {
            $query->where('id_perangkat', $id_perangkat);
        }

        if ($period == '1hour') {
            // Ambil data 1 jam terakhir
            $query->where('created_at', '>=', now()->subHour());
        } elseif ($period == '1day') {
            // Ambil data 1 hari terakhir
            $query->where('created_at', '>=', now()->subDay());
        } else {
            // Default: Ambil 200 data terbaru
            $query->take(200);
        }

        $rawData = $query->get();

        // Murni tanpa perataan (rata-rata/chunking) agar nilai Max/Min asli (Puncak Beban) terbaca langsung oleh Flutter
        $groupedData = $rawData->map(function ($item) {
            return [
                'suhu' => round($item->suhu, 1),
                'suhu_lingkungan' => round($item->suhu_lingkungan, 1),
                'created_at' => $item->created_at,
            ];
        })->values();

        // Balik urutan agar dari lama ke baru untuk grafik
        return response()->json($groupedData->reverse()->values());
    }

    public function updateTracker(Request $request)
    {
        // 1. Tangkap semua data JSON mentah dari ESP32
        $payload = $request->all();

        // 2. Siapkan URL Firebase dan Auth
        $firebaseUrl = 'https://smartsapi-default-rtdb.asia-southeast1.firebasedatabase.app/sapi_1.json';
        $authKey = 'AIzaSyBAvqKUiVFdlBOL5LBI6fA_qTz2H6J7NAQ';

        // 3. Teruskan data ke Firebase menggunakan metode PATCH (HTTPS)
        // Kita pakai \Illuminate\Support\Facades\Http agar tidak perlu tambah "use" di atas
        $response = \Illuminate\Support\Facades\Http::patch($firebaseUrl . '?auth=' . $authKey, $payload);

        // 4. Cek apakah berhasil mendarat di Firebase
        if ($response->successful()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data dari ESP32 berhasil di-relay ke Firebase',
                'firebase_response' => $response->json()
            ], 200);
        }

        // 5. Jika ditolak oleh Firebase
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal meneruskan data ke Firebase',
            'details' => $response->body()
        ], $response->status());
    }

    public function aktivitas(Request $request)
    {
        $period = $request->query('period', 'default'); // default, 1hour, 1day
        $id_perangkat = $request->query('id_perangkat');

        $query = Data1::orderBy('created_at', 'desc');

        if ($id_perangkat) {
            $query->where('id_perangkat', $id_perangkat);
        }

        if ($period == '1hour') {
            $query->where('created_at', '>=', now()->subHour());
        } elseif ($period == '1day') {
            $query->where('created_at', '>=', now()->subDay());
        } else {
            $query->take(200);
        }

        $rawData = $query->get();

        // Kelompokkan data per 1 menit agar lebih ringan di frontend
        $groupedData = $rawData->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i');
        });

        $aktivitasData = $groupedData->map(function ($items, $minute) {
            $isActive = false;
            foreach ($items as $item) {
                $acc_magnitude = sqrt(pow($item->acc_x, 2) + pow($item->acc_y, 2) + pow($item->acc_z, 2));
                // Logika AI: Jika magnitude jauh dari gravitasi bumi (9.8), berarti ada pergerakan
                if ($acc_magnitude > 12.0 || $acc_magnitude < 7.0) {
                    $isActive = true;
                    break; // Cukup 1 gerakan terdeteksi dalam 1 menit tersebut
                }
            }

            return [
                'waktu' => $minute . ':00',
                'aktivitas' => $isActive ? 'Aktif/Berjalan' : 'Diam',
            ];
        })->values();

        return response()->json($aktivitasData);
    }
}
