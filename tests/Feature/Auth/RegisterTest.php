<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * =============================================================
     * TEST 1: Memastikan halaman register (web) berhasil dimuat
     * =============================================================
     * Sesuai modul: test_render_page()
     * 
     * Di proyek kita, halaman register ada di route GET /register
     * (web.php) yang merender view 'auth.register'.
     * Kita cek apakah halaman mengembalikan status HTTP 200 (OK).
     */
    public function test_render_page()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    /**
     * =============================================================
     * TEST 2: Memastikan registrasi via API berhasil
     * =============================================================
     * Sesuai modul: test_submit_data()
     * 
     * PENYESUAIAN dari modul:
     * - Modul pakai POST /register (web) → Kita pakai POST /api/register (API)
     * - Modul pakai 'name' → Proyek kita pakai 'nama_lengkap'
     * - Modul pakai assertAuthenticated() → Kita cek JSON response + token
     * - Modul pakai assertRedirect('/home') → API kita return JSON, bukan redirect
     * 
     * Alasan: Proyek backsapi menggunakan Laravel Sanctum (token-based API),
     * bukan session-based web auth seperti di modul.
     */
    public function test_submit_data()
    {
        $response = $this->postJson('/api/register', [
            'nama_lengkap'  => 'Peternak Test',
            'email'         => 'peternak.test@example.com',
            'password'      => 'rahasia123',
        ]);

        // Cek response status 201 (Created) — registrasi berhasil
        $response->assertStatus(201);

        // Cek struktur JSON yang dikembalikan sesuai AuthController
        $response->assertJsonStructure([
            'success',
            'message',
            'data',
            'token',
        ]);

        // Cek nilai 'success' = true
        $response->assertJson([
            'success' => true,
            'message' => 'Registrasi Berhasil',
        ]);

        // Cek data tersimpan di database tabel 'peternaks'
        $this->assertDatabaseHas('peternaks', [
            'email' => 'peternak.test@example.com',
        ]);
    }

    /**
     * =============================================================
     * TEST 3: Memastikan registrasi gagal jika email sudah terdaftar
     * =============================================================
     * Test tambahan untuk memastikan validasi 'unique:peternaks' bekerja.
     */
    public function test_register_gagal_email_sudah_terdaftar()
    {
        // Daftarkan user pertama kali
        $this->postJson('/api/register', [
            'nama_lengkap'  => 'Peternak Pertama',
            'email'         => 'sama@example.com',
            'password'      => 'rahasia123',
        ]);

        // Coba daftar lagi dengan email yang sama
        $response = $this->postJson('/api/register', [
            'nama_lengkap'  => 'Peternak Kedua',
            'email'         => 'sama@example.com',
            'password'      => 'rahasia456',
        ]);

        // Harus gagal dengan status 422 (Validation Error)
        $response->assertStatus(422);
    }
}
