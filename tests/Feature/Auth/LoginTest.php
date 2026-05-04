<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Peternak;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * =============================================================
     * TEST 1: Memastikan endpoint login bisa diakses
     * =============================================================
     * Sesuai modul: test_render_page()
     * 
     * PENYESUAIAN dari modul:
     * - Modul pakai GET /login (halaman web) → assertStatus(200)
     * - Proyek kita TIDAK punya halaman login web (login via Flutter app)
     * - Jadi kita test endpoint API: POST /api/login harus merespons
     *   (bukan 404 / not found)
     * 
     * Catatan: Kita kirim POST tanpa data untuk membuktikan endpoint
     * aktif dan merespons (422 = endpoint ada, tapi validasi gagal).
     */
    public function test_endpoint_login_aktif()
    {
        $response = $this->postJson('/api/login', []);

        // 422 = endpoint ada dan validasi berjalan (bukan 404)
        $response->assertStatus(422);
    }

    /**
     * =============================================================
     * TEST 2: Memastikan login berhasil dengan kredensial yang benar
     * =============================================================
     * Sesuai modul: test_submit_data_admin_success()
     * 
     * PENYESUAIAN dari modul:
     * - Modul pakai POST /login (web form) → Kita pakai POST /api/login (API)
     * - Modul pakai assertAuthenticated() → Kita cek token di JSON response
     * - Modul pakai assertRedirect('admin/home') → API kita return JSON
     * - Modul pakai user hardcoded → Kita buat user dulu pakai factory/create
     * 
     * Alasan: Login di backsapi mengembalikan JSON berisi token Sanctum,
     * bukan redirect ke halaman admin.
     */
    public function test_login_berhasil()
    {
        // 1. Siapkan data user di database testing
        $peternak = Peternak::create([
            'nama_lengkap' => 'Budi Peternak',
            'email'        => 'budi@example.com',
            'password'     => Hash::make('rahasia123'),
        ]);

        // 2. Kirim request login
        $response = $this->postJson('/api/login', [
            'email'    => 'budi@example.com',
            'password' => 'rahasia123',
        ]);

        // 3. Cek response sukses (status 200)
        $response->assertStatus(200);

        // 4. Cek struktur JSON — harus ada token (pengganti assertAuthenticated)
        $response->assertJsonStructure([
            'success',
            'message',
            'token',
            'data',
        ]);

        // 5. Cek nilai success = true
        $response->assertJson([
            'success' => true,
            'message' => 'Login Berhasil',
        ]);
    }

    /**
     * =============================================================
     * TEST 3: Memastikan login gagal jika password salah
     * =============================================================
     * Test tambahan: memastikan sistem menolak kredensial yang salah.
     */
    public function test_login_gagal_password_salah()
    {
        // 1. Buat user
        Peternak::create([
            'nama_lengkap' => 'Siti Peternak',
            'email'        => 'siti@example.com',
            'password'     => Hash::make('passwordbenar'),
        ]);

        // 2. Coba login dengan password salah
        $response = $this->postJson('/api/login', [
            'email'    => 'siti@example.com',
            'password' => 'passwordsalah',
        ]);

        // 3. Harus gagal dengan status 401 (Unauthorized)
        $response->assertStatus(401);

        // 4. Cek pesan error
        $response->assertJson([
            'success' => false,
            'message' => 'Email atau Password salah!',
        ]);
    }
}
