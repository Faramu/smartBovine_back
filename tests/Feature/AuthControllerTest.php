<?php

namespace Tests\Feature;

use App\Models\Peternak;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class AuthControllerTest extends TestCase
{
    // Menggunakan DatabaseTransactions agar data test di rollback setelah selesai 
    // (lebih aman untuk database MySQL lokal dibanding RefreshDatabase yang me-reset semua tabel)
    use DatabaseTransactions;

    /**
     * Whitebox Testing: Skenario Path 1 (Validasi Sukses & Data Disimpan)
     */
    public function test_register_berhasil_menyimpan_data()
    {
        $response = $this->postJson('/api/register', [
            'nama_lengkap' => 'Budi Peternak',
            'email' => 'budi_test@smartbovine.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['success', 'message', 'data', 'token']);
        
        $this->assertDatabaseHas('peternaks', [
            'email' => 'budi_test@smartbovine.com'
        ]);
    }

    /**
     * Whitebox Testing: Skenario Path 2 (Validasi Gagal -> Kembalikan 422)
     */
    public function test_register_gagal_karena_validasi()
    {
        $response = $this->postJson('/api/register', [
            'nama_lengkap' => '', // Kosong agar memicu if ($validator->fails())
            'email' => 'bukan-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
                 ->assertJsonStructure(['success', 'errors']);
    }

    /**
     * Whitebox Testing: Skenario Path 3 (Login Berhasil)
     */
    public function test_login_berhasil_dengan_kredensial_benar()
    {
        $peternak = Peternak::create([
            'nama_lengkap' => 'Login Test',
            'email' => 'login_test@smartbovine.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login_test@smartbovine.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /**
     * Whitebox Testing: Skenario Path 4 (Login Gagal karena if (!$peternak || !Hash::check))
     */
    public function test_login_gagal_dengan_kredensial_salah()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'tidak_ada@smartbovine.com',
            'password' => 'salahpassword',
        ]);

        $response->assertStatus(401)
                 ->assertJson(['success' => false, 'message' => 'Email atau Password salah!']);
    }
}
