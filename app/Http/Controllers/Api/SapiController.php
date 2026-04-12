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
            'suhu' => 'required|numeric',
            'suhu_lingkungan' => 'required|numeric',
            'acc_x' => 'required|numeric',
            'acc_y' => 'required|numeric',
            'acc_z' => 'required|numeric',
        ]);

        // Simpan ke database
        $simpan = Data1::create($validated);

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

    $query = Data1::orderBy('created_at', 'desc');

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

    // Logika Rata-rata per 10 data (Chunking)
    // 200 data / 10 = 20 titik di grafik
    $groupedData = $rawData->chunk(10)->map(function ($chunk) {
        return [
            'suhu' => round($chunk->avg('suhu'), 1),
            'suhu_lingkungan' => round($chunk->avg('suhu_lingkungan'), 1),
            // Ambil waktu dari data tengah atau terbaru dalam chunk tersebut
            'created_at' => $chunk->first()->created_at,
        ];
    })->values();

    // Balik urutan agar dari lama ke baru untuk grafik
    return response()->json($groupedData->reverse()->values());
}
}
