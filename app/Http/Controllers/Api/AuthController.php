<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peternak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|string|unique:peternaks',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Simpan ke Database
        $peternak = Peternak::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
        ]);

        // 3. Buat Token Sanctum
        $token = $peternak->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi Berhasil',
            'data' => $peternak,
            'token' => $token,
        ], 201);
    }


    // Di App\Http\Controllers\Api\AuthController.php (Atau buat WebAuthController)

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function webRegister(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:peternaks',
            'password' => 'required|min:6',
        ]);

        Peternak::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Akun berhasil dibuat! Silakan login di aplikasi mobile.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $peternak = Peternak::where('email', $request->email)->first();

        if (!$peternak || !Hash::check($request->password, $peternak->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah!'
            ], 401);
        }

        $token = $peternak->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil',
            'token' => $token,
            'data' => $peternak
        ]);
    }
}
