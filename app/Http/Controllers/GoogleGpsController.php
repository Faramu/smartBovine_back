<?php

namespace App\Http\Controllers;

use App\Models\CobaGoogleGps; // Pastikan buat modelnya dulu
use Illuminate\Http\Request;

class GoogleGpsController extends Controller
{
    public function index() {
        $locations = CobaGoogleGps::orderBy('created_at', 'asc')->get();
        $paths = $locations->groupBy('device_name')->map(function ($group) {
            return $group->map(function ($item) {
                return ['lat' => (float)$item->latitude, 'lng' => (float)$item->longitude];
            });
        });

        return view('gps.google_index', compact('locations', 'paths'));
    }

    public function store(Request $request) {
        CobaGoogleGps::create($request->all());
        return back();
    }
}
