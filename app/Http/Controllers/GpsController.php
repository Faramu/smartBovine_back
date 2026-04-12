<?php

namespace App\Http\Controllers;

use App\Models\CobaGps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GpsController extends Controller
{
    public function index() {
    $locations = CobaGps::orderBy('created_at', 'asc')->get();

    // Ambil SEMUA pagar, bukan cuma satu
    $semuaPagar = DB::table('pagar_virtual')->get();

    $paths = $locations->groupBy('device_name')->map(function ($group) {
        return $group->map(function ($item) {
            return [(float)$item->latitude, (float)$item->longitude];
        });
    });

    // Logika cek geofence (Cek ke SEMUA pagar yang ada)
    $allStatus = [];
    foreach ($locations->groupBy('device_name') as $name => $group) {
        $lastPos = $group->last();
        $isSafe = false;

        foreach ($semuaPagar as $p) {
            if ($this->checkGeofence($lastPos->latitude, $lastPos->longitude, json_decode($p->coordinates))) {
                $isSafe = true; // Aman jika masuk ke SALAH SATU pagar
                break;
            }
        }

        $allStatus[] = [
            'name' => $name,
            'is_safe' => $isSafe,
            'msg' => $isSafe ? "✅ $name Aman" : "⚠️ BAHAYA! $name di Luar Semua Area!"
        ];
    }

    return view('gps.index', compact('locations', 'paths', 'semuaPagar', 'allStatus'));
}

public function hapusPagar($id) {
    DB::table('pagar_virtual')->where('id', $id)->delete();
    return response()->json(['success' => true]);
}

    public function store(Request $request) {
    // 1. Simpan data lokasi
    $gps = CobaGps::create($request->all());

    // 2. Ambil pagar terbaru
    $area = DB::table('pagar_virtual')->latest()->first();
    $pesan = "Lokasi " . $request->device_name . " berhasil diperbarui.";

    if ($area) {
        $polygon = json_decode($area->coordinates);
        $isInside = $this->checkGeofence($request->latitude, $request->longitude, $polygon);

        if ($isInside) {
            $pesan = "✅ Sapi (" . $request->device_name . ") aman di dalam area.";
        } else {
            // Pesan lebih spesifik
            $pesan = "⚠️ BAHAYA! Sapi (" . $request->device_name . ") berada di LUAR AREA!";
        }
    }

    return back()->with('status_geofence', $pesan);
}

    public function simpanPagar(Request $request) {
    // Gunakan updateOrInsert agar data tidak menumpuk di DB
    DB::table('pagar_virtual')->updateOrInsert(
        ['nama_area' => 'Area Sapi Utama'], // Cari data dengan nama ini
        [
            'coordinates' => json_encode($request->coords),
            'updated_at' => now(),
            'created_at' => now()
        ]
    );
    return response()->json(['success' => true]);
}

    private function checkGeofence($lat, $lng, $polygon) {
        $inside = false;
        $j = count($polygon) - 1;
        for ($i = 0; $i < count($polygon); $i++) {
            if (($polygon[$i][1] > $lng) != ($polygon[$j][1] > $lng) &&
                ($lat < ($polygon[$j][0] - $polygon[$i][0]) * ($lng - $polygon[$i][1]) / ($polygon[$j][1] - $polygon[$i][1]) + $polygon[$i][0])) {
                $inside = !$inside;
            }
            $j = $i;
        }
        return $inside;
    }
}
