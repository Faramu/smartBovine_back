<?php
// app/Http/Controllers/LokasiSapi1Controller.php

namespace App\Http\Controllers;

use App\Models\LokasiSapi1;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LokasiSapi1Controller extends Controller
{
    // GET /api/lokasi-sapi-1
    public function index(): JsonResponse
    {
        $data = LokasiSapi1::latest()->paginate(50);
        return response()->json($data);
    }

    // GET /api/lokasi-sapi-1/latest
    public function latest(): JsonResponse
    {
        $data = LokasiSapi1::latest()->first();
        return response()->json($data);
    }

    // POST /api/lokasi-sapi-1
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device' => 'nullable|string|max:50',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kmph' => 'nullable|numeric|min:0',
        ]);

        $lokasi = LokasiSapi1::create($validated);

        return response()->json($lokasi, 201);
    }

    // GET /api/lokasi-sapi-1/{id}
    public function show(LokasiSapi1 $lokasiSapi1): JsonResponse
    {
        return response()->json($lokasiSapi1);
    }

    // DELETE /api/lokasi-sapi-1/{id}
    public function destroy(LokasiSapi1 $lokasiSapi1): JsonResponse
    {
        $lokasiSapi1->delete();
        return response()->json(['message' => 'Data dihapus.']);
    }
}