<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sapi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelolaSapiController extends Controller
{
    /**
     * Ambil semua data sapi.
     */
    public function index()
    {
        $sapi = Sapi::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $sapi,
        ]);
    }

    /**
     * Ambil opsi enum untuk dropdown di Flutter.
     */
    public function options()
    {
        return response()->json([
            'success' => true,
            'jenis_sapi' => Sapi::jenisSapiOptions(),
            'jenis_kelamin' => ['Jantan', 'Betina'],
        ]);
    }

    /**
     * Simpan sapi baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_sapi'     => 'nullable|string|max:255',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'jenis_sapi'    => 'required|in:' . implode(',', Sapi::jenisSapiOptions()),
            'umur_bulan'    => 'required|integer|min:0',
            'berat_kg'      => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $sapi = Sapi::create($request->only([
            'nama_sapi', 'jenis_kelamin', 'jenis_sapi', 'umur_bulan', 'berat_kg',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Sapi berhasil ditambahkan!',
            'data'    => $sapi,
        ], 201);
    }

    /**
     * Ambil detail sapi berdasarkan ID.
     */
    public function show($id)
    {
        $sapi = Sapi::find($id);

        if (!$sapi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sapi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $sapi,
        ]);
    }

    /**
     * Update data sapi.
     */
    public function update(Request $request, $id)
    {
        $sapi = Sapi::find($id);

        if (!$sapi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sapi tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_sapi'     => 'nullable|string|max:255',
            'jenis_kelamin' => 'sometimes|in:Jantan,Betina',
            'jenis_sapi'    => 'sometimes|in:' . implode(',', Sapi::jenisSapiOptions()),
            'umur_bulan'    => 'sometimes|integer|min:0',
            'berat_kg'      => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $sapi->update($request->only([
            'nama_sapi', 'jenis_kelamin', 'jenis_sapi', 'umur_bulan', 'berat_kg',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data sapi berhasil diperbarui!',
            'data'    => $sapi,
        ]);
    }

    /**
     * Hapus data sapi.
     */
    public function destroy($id)
    {
        $sapi = Sapi::find($id);

        if (!$sapi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sapi tidak ditemukan',
            ], 404);
        }

        $sapi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data sapi berhasil dihapus!',
        ]);
    }
}
