<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PerangkatController extends Controller
{
    /**
     * Ambil semua data perangkat beserta info sapi-nya.
     */
    public function index()
    {
        $perangkat = Perangkat::with('sapi')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $perangkat,
        ]);
    }

    /**
     * Simpan perangkat baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_perangkat' => 'required|string|unique:perangkat',
            'id_sapi'      => 'nullable|exists:sapi,id_sapi|unique:perangkat,id_sapi',
            'status_alat'  => 'required|in:Aktif,Non Aktif',
            'rekam_data'   => 'required|in:Aktif,Non Aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $perangkat = Perangkat::create($request->only([
            'id_perangkat', 'id_sapi', 'status_alat', 'rekam_data',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil ditambahkan!',
            'data'    => $perangkat,
        ], 201);
    }

    /**
     * Update data perangkat (seperti ubah status alat / rekam data).
     */
    public function update(Request $request, $id)
    {
        $perangkat = Perangkat::find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Data perangkat tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_sapi'      => [
                'nullable', 
                'exists:sapi,id_sapi', 
                \Illuminate\Validation\Rule::unique('perangkat', 'id_sapi')->ignore($id, 'id_perangkat')
            ],
            'status_alat'  => 'sometimes|in:Aktif,Non Aktif',
            'rekam_data'   => 'sometimes|in:Aktif,Non Aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $perangkat->update($request->only([
            'id_sapi', 'status_alat', 'rekam_data',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data perangkat berhasil diperbarui!',
            'data'    => $perangkat,
        ]);
    }

    /**
     * Hapus data perangkat.
     */
    public function destroy($id)
    {
        $perangkat = Perangkat::find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Data perangkat tidak ditemukan',
            ], 404);
        }

        $perangkat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data perangkat berhasil dihapus!',
        ]);
    }
}
